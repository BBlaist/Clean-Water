<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

test('guests must sign in to view receipts', function () {
    $this->get('/profile/receipts')->assertRedirectToRoute('login');
});

test('a donor without receipts sees the empty state', function () {
    $user = User::factory()->create();

    $user->receiptDetails()->create([
        'full_legal_name' => 'Original Name',
        'street_address' => 'Test Street 12',
        'postal_code' => '1234 AB',
        'city' => 'Rotterdam',
        'country_code' => 'NL',
    ]);

    $this->actingAs($user)->get('/profile/receipts')
        ->assertOk()
        ->assertSee('You have no receipts yet.');
});

test('a donor sees their own issued receipts in date order', function () {
    $user = User::factory()->create(['name' => 'Updated Profile Name']);
    $user->receiptDetails()->create([
        'full_legal_name' => 'Original Name',
        'street_address' => 'Test Street 12',
        'postal_code' => '1234 AB',
        'city' => 'Rotterdam',
        'country_code' => 'NL',
    ]);
    $otherUser = User::factory()->create();
    createReceiptRecord($user, 'CW-OLDER', '2026-10-18 10:00:00');
    createReceiptRecord($user, 'CW-NEWER', '2026-11-18 10:00:00', '123456789');
    createReceiptRecord($otherUser, 'CW-OTHER-DONOR', '2026-12-01 10:00:00');

    $response = $this->actingAs($user)->get('/profile/receipts')
        ->assertOk()
        ->assertSeeInOrder(['CW-NEWER', 'CW-OLDER'])
        ->assertSee([
            '18/11/2026',
            'Donor as recorded on the receipt',
            'Example Street 1',
            'Recipient as recorded on the receipt',
            'Example Avenue 2',
            '123456789',
        ])
        ->assertDontSee('CW-OTHER-DONOR');

    // The donation popup outside the list pre-fills the current account name.
    $list = str($response->getContent())->between('<ul aria-label="Receipts"', '</ul>');
    expect($list->toString())->not->toContain('Updated Profile Name');
});

test('deleting an account removes its receipts', function () {
    $user = User::factory()->create();
    createReceiptRecord($user, 'CW-DELETE', '2026-11-18 10:00:00');

    $response = $this->actingAs($user)->delete('/profile', ['password' => 'password']);

    $response->assertRedirect('/');
    $this->assertGuest();
    $this->assertModelMissing($user);
    $this->assertDatabaseMissing('receipts', ['receipt_number' => 'CW-DELETE']);
});

function createReceiptRecord(User $user, string $number, string $issuedAt, ?string $rsin = null): void
{
    DB::table('receipts')->insert([
        'user_id' => $user->id,
        'receipt_number' => $number,
        'issued_at' => $issuedAt,
        'donor_full_name' => 'Donor as recorded on the receipt',
        'donor_address' => "Example Street 1\n1234 AB Test City",
        'recipient_legal_name' => 'Recipient as recorded on the receipt',
        'recipient_address' => 'Example Avenue 2',
        'recipient_rsin' => $rsin,
    ]);
}
