<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Project::query()->firstOrCreate(
            ['title' => 'BCWD Online Portal'],
            [
                'description' => 'A UI/UX design for the Butuan City Water District portal, covering login, news, service advisories, and e-bill registration.',
                'category' => 'UI/UX Design',
                'project_url' => null,
                'image' => 'images/bcwd-login.webp',
            ],
        );

        Project::query()->firstOrCreate(
            ['title' => 'Graphic Design Collection'],
            [
                'description' => 'A curated set of visual designs, from cosmetic brand layouts to food and beverage posters.',
                'category' => 'Graphic Design',
                'project_url' => null,
                'image' => 'images/blush.png',
            ],
        );
    }
}
