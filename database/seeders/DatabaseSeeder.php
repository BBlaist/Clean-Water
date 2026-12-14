<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'cleanwater@gmail.com'],
            [
                'name' => 'Clean water',
                'password' => 'password',
            ],
        );

        $projects = collect([
            [
                'name' => 'India River Cleanup',
                'short_description' => 'Removing plastic waste from rivers in India.',
                'image_path' => 'images/project-india.jpeg',
            ],
            [
                'name' => 'Spanish Coastline Cleanup',
                'short_description' => 'Protecting the Spanish coastline from plastic pollution.',
                'image_path' => 'images/project-spain.jpg',
            ],
            [
                'name' => 'Ocean Plastic Recovery',
                'short_description' => 'Recovering plastic waste from ocean environments.',
                'image_path' => 'images/cleanbeach.jpg',
            ],
            [
                'name' => 'Turtle Habitat Restoration',
                'short_description' => 'Restoring clean habitats for marine wildlife.',
                'image_path' => 'images/turtles-in-ocean.avif',
            ],
        ])->map(fn (array $attributes) => Project::firstOrCreate(
            ['name' => $attributes['name']],
            $attributes,
        ));

        $monthlySubscriptionId = Donation::query()
            ->where('payment_reference', 'seed-monthly-donation-1')
            ->value('subscription_id');

        if ($monthlySubscriptionId === null) {
            $monthlySubscriptionId = DB::table('subscriptions')->insertGetId([
                'frequency' => '28',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $donations = [
            [
                'payment_reference' => 'seed-monthly-donation-1',
                'project_id' => $projects[0]->id,
                'subscription_id' => $monthlySubscriptionId,
                'amount_cents' => 1500,
                'paid_at' => now()->subMonth(),
            ],
            [
                'payment_reference' => 'seed-monthly-donation-2',
                'project_id' => $projects[1]->id,
                'subscription_id' => $monthlySubscriptionId,
                'amount_cents' => 1500,
                'paid_at' => now(),
            ],
            [
                'payment_reference' => 'seed-one-time-donation',
                'project_id' => $projects[1]->id,
                'subscription_id' => null,
                'amount_cents' => 2500,
                'paid_at' => now(),
            ],
        ];

        foreach ($donations as $attributes) {
            $donation = Donation::query()->firstOrNew([
                'payment_reference' => $attributes['payment_reference'],
            ]);
            $donation->user_id = $user->id;
            $donation->project_id = $attributes['project_id'];
            $donation->subscription_id = $attributes['subscription_id'];
            $donation->amount_cents = $attributes['amount_cents'];
            $donation->paid_at = $attributes['paid_at'];
            $donation->save();
        }
    }
}
