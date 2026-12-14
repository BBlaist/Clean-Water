<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Project;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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

        $monthlySubscription = Subscription::firstOrCreate([
            'frequency' => '28',
        ]);

        $donations = [
            [
                'project_id' => $projects[0]->id,
                'subscription_id' => $monthlySubscription->id,
                'amount_cents' => 1500,
            ],
            [
                'project_id' => $projects[1]->id,
                'subscription_id' => $monthlySubscription->id,
                'amount_cents' => 1500,
            ],
            [
                'project_id' => $projects[1]->id,
                'subscription_id' => null,
                'amount_cents' => 2500,
            ],
        ];

        foreach ($donations as $attributes) {
            $donation = Donation::query()->firstOrNew([
                'user_id' => $user->id,
                'project_id' => $attributes['project_id'],
                'subscription_id' => $attributes['subscription_id'],
                'amount_cents' => $attributes['amount_cents'],
            ]);
            $donation->save();
        }
    }
}
