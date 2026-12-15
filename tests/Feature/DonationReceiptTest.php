<?php

use App\Models\Donation;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->withoutVite();
    $this->donor = User::factory()->create();
    $this->project = Project::create([
        'name' => 'Turtle Habitat Restoration',
        'short_description' => 'Clean nesting areas',
        'image_path' => 'images/turtles-in-ocean.avif',
    ]);
    $this->details = [
        'full_legal_name' => 'Original Name',
        'street_address' => 'Test Street 12',
        'postal_code' => '1234 AB',
        'city' => 'Rotterdam',
        'country_code' => 'NL',
    ];
    $this->payment = [
        'donation-frequency' => 'once',
        'donation-project' => $this->project->id,
        'donation-amount' => '15.75',
        'donation-name' => 'Checkout Name',
        'donation-email' => $this->donor->email,
    ];
});

test('each payment creates its own receipt with the saved donor and project details', function (string $frequency) {
    $this->donor->receiptDetails()->create($this->details);
    $this->actingAs($this->donor);
    $this->payment['donation-frequency'] = $frequency;
    foreach ([1, 2] as $count) {
        $response = $this->from('/profile')->post('/donations', $this->payment);
        $response->assertRedirect('/profile')->assertSessionHas('donation_success', true);
        $this->assertDatabaseCount('receipts', $count);
        $donation = Donation::latest('id')->firstOrFail();
        $record = DB::table('receipts')->where('donation_id', $donation->id)->sole();
        $response->assertSessionHas('donation_receipt_id', $record->id);
        expect($record->user_id)->toBe($this->donor->id)
            ->and($record->amount_cents)->toBe(1575)
            ->and($record->issued_at)->toBe($donation->paid_at->toDateTimeString())
            ->and($record->donor_full_name)->toBe('Original Name')
            ->and($record->donor_address)->toBe("Test Street 12\n1234 AB Rotterdam\nNL")
            ->and($record->project_name)->toBe('Turtle Habitat Restoration');
    }

    $this->project->update(['name' => 'Changed project']);
    $this->donor->receiptDetails()->update(['full_legal_name' => 'Changed Name']);
    $this->get('/profile')->assertOk()->assertSee(route('profile.receipts.download', $record->id));
    $listing = $this->get('/profile/receipts?amount=15,75')->assertOk()
        ->assertSeeText(['€15,75', 'Original Name', 'Turtle Habitat Restoration', $record->receipt_number])
        ->assertDontSeeText('Changed Name');
    expect(str($listing->getContent())->between('<ul aria-label="Receipts"', '</ul>')->toString())
        ->not->toContain('Changed project');
    $this->get('/profile/receipts?amount=15,70')->assertDontSee($record->receipt_number);
})->with(['once', 'monthly']);

test('donations stay private until all receipt details are saved', function (string $frequency) {
    $this->payment['donation-frequency'] = $frequency;
    $this->actingAs($this->donor)->from('/profile')->post('/donations', $this->payment)
        ->assertRedirect('/profile')->assertSessionHas('donation_success', true)
        ->assertSessionMissing('donation_receipt_id');

    $receipt = DB::table('receipts')->sole();
    $url = route('profile.receipts.download', $receipt->id);
    $this->get('/profile')->assertOk()->assertSeeText('Fill in receipt details')->assertDontSee($url);
    $this->get('/profile/receipts?amount=15,75')->assertOk()
        ->assertSeeText('Complete your receipt details')
        ->assertSee(route('profile.settings', ['from' => 'receipts']).'#receipt-details')
        ->assertDontSee([$receipt->receipt_number, 'Download PDF', 'Filter receipts']);
    $this->get($url)->assertRedirectToRoute('profile.receipts');
    $this->get('/profile/settings?from=receipts')
        ->assertSee('id="receipt-details"', false)->assertSee('name="return_to_receipts"', false);

    $this->patch('/profile/receipt-details', $this->details + ['return_to_receipts' => '1'])
        ->assertSessionHasNoErrors()->assertRedirectToRoute('profile.receipts');
    $this->get('/profile/receipts')->assertOk()
        ->assertSeeText([$receipt->receipt_number, 'Original Name', 'Test Street 12', 'Download PDF']);
    $this->get($url)->assertOk()->assertDownload("receipt-{$receipt->id}.pdf")->assertHeader('Content-Type', 'application/pdf');

    $this->patch('/profile/receipt-details', ['full_legal_name' => 'New Name'] + $this->details)
        ->assertRedirectToRoute('profile.edit');
    $this->assertDatabaseCount('receipts', 1);
    $this->assertDatabaseHas('receipts', [
        'id' => $receipt->id, 'donor_full_name' => 'Original Name',
        'donor_address' => "Test Street 12\n1234 AB Rotterdam\nNL",
    ]);

    $other = User::factory()->create();
    $other->receiptDetails()->create($this->details);
    $this->actingAs($other)->get($url)->assertNotFound();
    $this->get('/profile/receipts')->assertDontSee($receipt->receipt_number);
})->with(['once', 'monthly']);

test('each field is required to see an existing receipt or download its PDF', function (string $field) {
    $this->donor->receiptDetails()->create($this->details);
    $this->actingAs($this->donor)->post('/donations', $this->payment);
    $record = DB::table('receipts')->sole();
    $this->donor->receiptDetails()->update([$field => ' ']);

    $this->get('/profile/receipts')->assertOk()->assertSeeText('Complete your receipt details')
        ->assertDontSee([$record->receipt_number, 'Download PDF', 'Download receipt (PDF)']);
    $this->get(route('profile.receipts.download', $record->id))->assertRedirectToRoute('profile.receipts');
    $this->patch('/profile/receipt-details', [$field => ' '] + $this->details)
        ->assertSessionHasErrorsIn('receiptDetails', $field);
})->with(['full_legal_name', 'street_address', 'postal_code', 'city', 'country_code']);

test('saving details completes only the current donor’s pending receipts', function () {
    $other = User::factory()->create();
    $this->actingAs($other)->post('/donations', $this->payment);
    $this->actingAs($this->donor)->post('/donations', $this->payment);
    $this->post('/donations', $this->payment);
    $this->patch('/profile/receipt-details', $this->details)->assertSessionHasNoErrors();

    $this->assertDatabaseHas('receipts', ['user_id' => $other->id, 'donor_address' => '']);
    expect(DB::table('receipts')->where('user_id', $this->donor->id)->where('donor_full_name', 'Original Name')->count())->toBe(2);
});

test('a rejected donation creates neither a receipt nor a subscription', function () {
    Mail::fake();
    $this->payment['donation-amount'] = '0';
    $this->payment['donation-frequency'] = 'monthly';
    $this->actingAs($this->donor)->post('/donations', $this->payment)->assertSessionHasErrors('donation-amount');
    $this->assertDatabaseCount('donations', 0);
    Mail::assertNothingSent();
    $this->assertDatabaseCount('subscriptions', 0);
    $this->assertDatabaseCount('receipts', 0);
});

test('account pages offer donation and return navigation', function () {
    $this->actingAs($this->donor)->get('/profile')->assertOk()
        ->assertSee('type="button" data-donate', false)->assertSeeText('Donate Now')
        ->assertDontSeeText('View donation plans');
    foreach (['/profile/settings', '/profile/receipts'] as $url) {
        $this->get($url)->assertOk()->assertSee('href="'.route('profile.edit').'"', false)->assertSeeText('Back to account');
    }
});

test('a failed receipt insert rolls back both the donation and its subscription', function () {
    Mail::fake();
    $this->withoutExceptionHandling();
    $this->payment['donation-frequency'] = 'monthly';
    config(['receipts.recipient_name' => null]);

    expect(fn () => $this->actingAs($this->donor)->post('/donations', $this->payment))
        ->toThrow(QueryException::class, 'recipient_legal_name');

    $this->assertDatabaseCount('donations', 0);
    Mail::assertNothingSent();
    $this->assertDatabaseCount('subscriptions', 0);
    $this->assertDatabaseCount('receipts', 0);
});
