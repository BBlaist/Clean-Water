<?php

use App\Models\Donation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('seeds four projects and the donor donation history across two projects', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $user = User::query()->where('email', 'cleanwater@gmail.com')->firstOrFail();
    $donations = Donation::query()->where('user_id', $user->id)->get();
    $monthlyDonations = $donations->filter(
        fn (Donation $donation) => $donation->subscription_id !== null,
    );

    $this->assertModelExists($user);
    $this->assertDatabaseCount('projects', 4);
    $this->assertDatabaseCount('subscriptions', 1);
    $this->assertDatabaseHas('subscriptions', ['frequency' => '28']);

    expect($donations)->toHaveCount(3);
    expect($monthlyDonations)->toHaveCount(2);
    expect($monthlyDonations->pluck('subscription_id')->unique())->toHaveCount(1);
    expect($donations->filter(
        fn (Donation $donation) => $donation->subscription_id === null,
    ))->toHaveCount(1);
    expect($donations->pluck('project_id')->unique())->toHaveCount(2);
});
