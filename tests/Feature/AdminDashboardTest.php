<?php

use App\Models\Donation;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('guests cannot change roles or delete accounts', function () {
    $this->patch(route('admin.users.update', $this->admin), ['role' => 'donor'])->assertRedirectToRoute('login');
    $this->delete(route('admin.users.destroy', $this->admin), ['confirm_delete' => 1])->assertRedirectToRoute('login');
    expect($this->admin->refresh()->role)->toBe('admin');
});

test('non-admin users cannot manage accounts', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => $role]));
    $this->patch(route('admin.users.update', $this->admin), ['role' => 'donor'])->assertForbidden();
    $this->delete(route('admin.users.destroy', $this->admin), ['confirm_delete' => 1])->assertForbidden();
    expect($this->admin->refresh()->role)->toBe('admin');
})->with(['support', 'donor']);

test('admins can search by name or email and page through the results', function () {
    User::factory()->count(11)->create(['name' => 'Example Donor']);
    $target = User::factory()->create(['name' => 'Example Support', 'email' => 'team@example.test', 'role' => 'support']);
    $this->actingAs($this->admin)->get('/admin?q=Example%20')->assertOk()
        ->assertViewHas('users', fn ($list) => $list->count() === 10 && $list->hasMorePages());
    $this->get('/admin?q=Example&page=2')->assertOk()->assertSeeText('Example Support');
    $this->get('/admin?q=team%40example.test')->assertOk()->assertSeeText($target->name)
        ->assertSee(route('admin.users.update', $target))->assertDontSeeText('Example Donor');
    $this->get('/admin?q=nonexistent-address-001')->assertSeeText('No users found');
    $this->get('/admin?page=3')->assertRedirect('/admin?q=&page=2#users');
});

test('the three account pages have the selected background', function (string $path) {
    $this->actingAs($this->admin)->get($path)->assertOk()->assertSee('bg-[#D4E1FF]', false);
})->with(['/profile', '/admin', '/profile/settings']);

test('admins can assign only supported roles to another account', function () {
    $member = User::factory()->create();
    $this->actingAs($this->admin)->from('/admin');
    $url = route('admin.users.update', $member);
    foreach (['support', 'admin', 'donor'] as $role) {
        $this->patch($url, ['role' => $role])->assertRedirect('/admin')->assertSessionHasNoErrors();
        expect($member->refresh()->role)->toBe($role)
            ->and($member->can('access-admin'))->toBe($role === 'admin');
    }
    $this->patch($url, ['role' => 'superuser'])->assertSessionHasErrors('role');
    $this->delete($url)->assertSessionHasErrors('confirm_delete');
    expect($member->refresh()->role)->toBe('donor');
});

test('admins cannot remove themselves on the dashboard or delete the last admin in profile settings', function () {
    $this->actingAs($this->admin)->get('/admin')->assertDontSee(route('admin.users.update', $this->admin));
    $this->patch(route('admin.users.update', $this->admin), ['role' => 'donor'])->assertForbidden();
    $this->delete(route('admin.users.destroy', $this->admin), ['confirm_delete' => 1])->assertForbidden();
    $this->delete('/profile', ['password' => 'password'])->assertSessionHasErrorsIn('userDeletion', 'password');
    expect($this->admin->refresh()->role)->toBe('admin');
    User::factory()->create(['role' => 'admin']);
    $this->delete('/profile', ['password' => 'password'])->assertRedirect('/');
    $this->assertModelMissing($this->admin);
});

test('project totals include paid guest and account donations and show empty projects', function () {
    $project = Project::create(['name' => 'River cleanup', 'short_description' => 'Rivers', 'image_path' => 'a.jpg']);
    Project::create(['name' => 'Beach cleanup', 'short_description' => 'Beaches', 'image_path' => 'b.jpg']);
    $project->donation()->create(['amount_cents' => 98765, 'paid_at' => now()->subYear()]);
    $project->donation()->create(['user_id' => $this->admin->id, 'amount_cents' => 25000, 'paid_at' => now()]);
    $project->donation()->create(['amount_cents' => 5000, 'paid_at' => null]);
    $this->actingAs($this->admin)->get('/admin')->assertOk()->assertViewHas('totalCents', 123765)
        ->assertSeeTextInOrder(['River cleanup', '2 donations', '€1.237,65', 'Beach cleanup', '0 donations', '€0,00']);
});

test('deleting a donor removes the profile and receipts and keeps the project total', function () {
    Mail::fake();
    $member = User::factory()->create();
    $member->receiptDetails()->create([
        'full_legal_name' => 'Test Donor', 'street_address' => 'Test Street 12',
        'postal_code' => '1234 AB', 'city' => 'Rotterdam', 'country_code' => 'NL',
    ]);
    $project = Project::create(['name' => 'Turtle habitat', 'short_description' => 'Turtles', 'image_path' => 't.jpg']);
    $this->actingAs($member)->from('/profile')->post('/donations', [
        'donation-project' => $project->id, 'donation-amount' => '12.50', 'donation-frequency' => 'monthly',
        'donation-name' => $member->name, 'donation-email' => $member->email,
    ])->assertSessionHas('donation_success', true);
    $this->assertDatabaseHas('receipts', ['user_id' => $member->id]);
    $this->actingAs($this->admin)->from('/admin')->delete(route('admin.users.destroy', $member), ['confirm_delete' => 1])
        ->assertRedirect('/admin')->assertSessionHas('admin_status');
    $this->assertModelMissing($member);
    $this->assertDatabaseMissing('receipts', ['user_id' => $member->id]);
    $this->assertDatabaseMissing('user_receipt_details', ['user_id' => $member->id]);
    expect(Donation::sole()->only(['user_id', 'name', 'email', 'bank_name']))->toBe([
        'user_id' => null, 'name' => null, 'email' => null, 'bank_name' => null,
    ]);
    $this->get('/admin')->assertOk()->assertViewHas('totalCents', 1250)->assertSeeText('€12,50');
});
