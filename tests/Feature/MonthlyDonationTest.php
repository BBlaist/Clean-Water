<?php

use App\Models\Donation;
use App\Models\Project;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->withoutVite();
    Mail::fake();
    $this->member = User::factory()->create();
    $this->project = Project::create([
        'name' => 'Coastal cleanup',
        'short_description' => 'Cleaner beaches',
        'image_path' => 'images/projects-banner.webp',
    ]);
    $this->payment = [
        'donation-frequency' => 'monthly',
        'donation-project' => $this->project->id,
        'donation-amount' => '14.75',
        'donation-name' => $this->member->name,
        'donation-email' => $this->member->email,
    ];
});

test('one-time payments, unpaid subscriptions and other frequencies do not activate the monthly card', function () {
    $this->actingAs($this->member)->get('/profile')->assertOk()->assertSeeText('Support a project');
    $this->post('/donations', ['donation-frequency' => 'once'] + $this->payment)->assertSessionHas('donation_success');
    foreach (['28', '7', '365'] as $frequency) {
        $this->member->donations()->create([
            'subscription_id' => Subscription::create(['frequency' => $frequency])->id,
            'project_id' => $this->project->id,
            'amount_cents' => 1000,
            'paid_at' => $frequency === '28' ? null : now(),
        ]);
    }

    $this->get('/profile')->assertOk()->assertSeeText('You have no active monthly donations.')
        ->assertSeeText('Donate Now')->assertSee('data-refresh-on-close="1"', false)
        ->assertDontSeeText('Cancel monthly donation');
});

test('cancelling an active subscription preserves payments and receipts and permits a new subscription', function () {
    $this->actingAs($this->member)->from('/profile')->post('/donations', $this->payment)
        ->assertSessionHas('donation_success');
    $subscription = Subscription::sole();
    $payment = Donation::sole();
    $url = route('profile.subscriptions.cancel', $subscription);
    $this->get('/profile')->assertOk()->assertSeeTextInOrder(['Monthly donation', 'Coastal cleanup', 'Active', '€14,75', 'Cancel monthly donation'])
        ->assertSee($url)->assertDontSeeText('Support a project');
    $this->patch($url)->assertSessionHasErrors('confirm_cancel');
    expect($subscription->refresh()->cancelled_at)->toBeNull();

    $this->patch($url, ['confirm_cancel' => 1])->assertRedirectToRoute('profile.edit');
    expect($subscription->refresh()->cancelled_at)->not->toBeNull();
    $this->get('/profile')->assertOk()->assertSeeText('Monthly donation cancelled.')
        ->assertSeeText('Support a project')->assertDontSee($url);
    $this->assertDatabaseHas('donations', ['id' => $payment->id, 'subscription_id' => $subscription->id, 'amount_cents' => 1475]);
    $this->assertDatabaseHas('receipts', ['donation_id' => $payment->id, 'amount_cents' => 1475]);
    $this->patch($url, ['confirm_cancel' => 1])->assertNotFound();
    $this->post('/donations', $this->payment)->assertSessionHas('donation_success');
    $this->get('/profile')->assertSeeText('Cancel monthly donation')->assertDontSee($url);
});

test('the account shows the latest paid amount per subscription and can cancel each independently', function () {
    $this->actingAs($this->member)->post('/donations', $this->payment)->assertSessionHas('donation_success');
    $first = Subscription::sole();
    $first->donation()->create([
        'user_id' => $this->member->id,
        'project_id' => $this->project->id,
        'paid_at' => now()->addDay(),
        'amount_cents' => 2230,
    ]);
    $this->post('/donations', ['donation-amount' => '6.50'] + $this->payment)->assertSessionHas('donation_success');
    $this->get('/profile')->assertOk()->assertViewHas('subscriptions', fn ($list) => $list->count() === 2)
        ->assertSeeText(['€22,30', '€6,50'])->assertDontSeeText('€14,75');
    $this->patch(route('profile.subscriptions.cancel', $first), ['confirm_cancel' => 1])->assertRedirectToRoute('profile.edit');
    $this->get('/profile')->assertSeeText('€6,50')->assertDontSeeText('€22,30')->assertDontSeeText('Support a project');
});

test('guests and other accounts cannot cancel a monthly donation', function () {
    $subscription = Subscription::create(['frequency' => '28']);
    $this->member->donations()->create([
        'subscription_id' => $subscription->id,
        'project_id' => $this->project->id,
        'amount_cents' => 1250,
        'paid_at' => now(),
    ]);
    $url = route('profile.subscriptions.cancel', $subscription);
    $this->patch($url, ['confirm_cancel' => 1])->assertRedirectToRoute('login');
    $this->actingAs(User::factory()->create())->get('/profile')->assertDontSee($url);
    $this->patch($url, ['confirm_cancel' => 1])->assertNotFound();
    expect($subscription->refresh()->cancelled_at)->toBeNull();
});

test('account deletion closes the subscription before detaching its paid history', function () {
    $this->actingAs($this->member)->post('/donations', $this->payment)->assertSessionHas('donation_success');
    $this->delete('/profile', ['password' => 'password'])->assertRedirect('/');
    expect(Subscription::sole()->cancelled_at)->not->toBeNull()
        ->and(Donation::sole()->user_id)->toBeNull();
});
