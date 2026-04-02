<?php

use App\Models\Page;
use App\Models\Journal;
use App\Models\SiteSetting;

beforeEach(function () {
    SiteSetting::create(['key' => 'site_name', 'value' => 'Test Portfolio']);
    SiteSetting::create(['key' => 'email', 'value' => 'test@test.com']);
    SiteSetting::create(['key' => 'instagram', 'value' => '']);
    SiteSetting::create(['key' => 'copyright', 'value' => '']);
});

it('shows the homepage', function () {
    Journal::factory()->featured()->create(['is_published' => true]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertViewHas('projects');
});

it('shows the work index', function () {
    Journal::factory()->count(3)->create(['is_published' => true]);

    $this->get(route('work.index'))
        ->assertSuccessful()
        ->assertViewHas('projects');
});

it('shows a published project', function () {
    $project = Journal::factory()->create(['is_published' => true]);

    $this->get(route('work.show', $project))
        ->assertSuccessful()
        ->assertViewHas('project');
});

it('returns 404 for unpublished project', function () {
    $project = Journal::factory()->create(['is_published' => false]);

    $this->get(route('work.show', $project))
        ->assertNotFound();
});

it('shows commissions page', function () {
    Page::factory()->create(['slug' => 'commissions']);

    $this->get(route('commissions'))
        ->assertSuccessful()
        ->assertViewHas('page');
});

it('shows contact page', function () {
    Page::factory()->create(['slug' => 'contact-cv']);

    $this->get(route('contact'))
        ->assertSuccessful()
        ->assertViewHas('page');
});
