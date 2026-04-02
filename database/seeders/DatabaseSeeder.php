<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Page;
use App\Models\Photo;
use App\Models\PhotoCommission;
use App\Models\Journal;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@ninagblog.test',
            'password' => bcrypt('password'),
        ]);

        Page::create([
            'title' => 'Commissions',
            'slug' => 'commissions',
            'body' => '<h2>Commission Information</h2><p>I am currently open for commissions. Please reach out via email to discuss your project, timeline, and rates.</p><h3>What I Offer</h3><ul><li>Portrait photography</li><li>Editorial & fashion</li><li>Events & weddings</li><li>Commercial & product</li></ul><p>Each project is unique. Let\'s create something beautiful together.</p>',
        ]);

        Page::create([
            'title' => 'Contact & CV',
            'slug' => 'contact-cv',
            'body' => '<h2>Contact</h2><p>For inquiries, collaborations, or bookings, please get in touch.</p><h3>Experience</h3><ul><li>Freelance Photographer — 2020–Present</li><li>Studio Assistant, Light & Co — 2018–2020</li><li>BA Photography, School of Visual Arts — 2018</li></ul>',
        ]);

        $projectNames = [
            'Ethereal Light' => true,
            'Urban Solitude' => true,
            'Quiet Mornings' => false,
            'Silver & Bone' => true,
            'The In-Between' => false,
        ];

        $sortOrder = 1;
        foreach ($projectNames as $name => $isFeatured) {
            $project = Journal::create([
                'title' => $name,
                'description' => fake()->paragraph(2),
                'sort_order' => $sortOrder++,
                'is_featured' => $isFeatured,
                'is_published' => true,
            ]);

            Photo::factory()
                ->count(rand(4, 8))
                ->sequence(fn ($sequence) => ['sort_order' => $sequence->index + 1])
                ->for($project)
                ->create();
        }


        $commissionNames = [
            'Portrait Session' => true,
            'Editorial Shoot' => false,
            'Event Coverage' => true,
        ];

        foreach ($commissionNames as $name => $isFeatured) {
            $commission = Gallery::create([
                'title' => $name,
                'description' => fake()->paragraph(2),
                'sort_order' => $sortOrder++,
                'is_published' => true,
            ]);

            PhotoCommission::factory()
                ->count(rand(4, 8))
                ->sequence(fn ($sequence) => ['sort_order' => $sequence->index + 1])
                ->for($commission)
                ->create();
        }

        $settings = [
            'site_name' => 'Nina G.',
            'instagram' => 'https://instagram.com/ninag',
            'email' => 'hello@ninagblog.test',
            'copyright' => '© '.date('Y').' Nina G. All rights reserved.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::create(['key' => $key, 'value' => $value]);
        }
    }
}