<?php

use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('guests must sign in to open a role page', function (string $routeName) {
    $this->get(route($routeName))->assertRedirectToRoute('login');
})->with(['customer-support.index', 'admin.index']);

test('regular users can access their account without access to the role pages', function () {
    $user = User::factory()->create();
    expect($user->refresh()->role)->toBe('donor');

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertOk()
        ->assertDontSee(route('customer-support.index'))
        ->assertDontSee(route('admin.index'));

    $this->get(route('customer-support.index'))->assertForbidden();
    $this->get(route('admin.index'))->assertForbidden();
});

test('customer support users can open the support page from their account', function () {
    $user = User::factory()->create(['role' => 'support']);

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertOk()
        ->assertSee(route('customer-support.index'))
        ->assertDontSee(route('admin.index'));

    $this->get(route('customer-support.index'))
        ->assertOk()
        ->assertViewIs('customer-support')
        ->assertSee('Back to account');

    $this->get(route('admin.index'))->assertForbidden();
});

test('admins can open the admin page from their account', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertOk()
        ->assertSee(route('admin.index'))
        ->assertDontSee(route('customer-support.index'));

    $this->get(route('admin.index'))
        ->assertOk()
        ->assertViewIs('admin')
        ->assertSee('Back to account');

    $this->get(route('customer-support.index'))->assertForbidden();
});
