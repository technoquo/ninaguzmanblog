<?php

use App\Models\Journal;
use App\Models\SiteSetting;

it('generates a slug from title on creation', function () {
    $project = Journal::factory()->create(['title' => 'My Great Project']);

    expect($project->slug)->toBe('my-great-project');
});

it('does not overwrite an explicit slug', function () {
    $project = Journal::factory()->create([
        'title' => 'My Project',
        'slug' => 'custom-slug',
    ]);

    expect($project->slug)->toBe('custom-slug');
});

it('scopes published projects', function () {
    Journal::factory()->create(['is_published' => true]);
    Journal::factory()->create(['is_published' => false]);

    expect(Journal::published()->count())->toBe(1);
});

it('scopes featured projects', function () {
    Journal::factory()->create(['is_featured' => true]);
    Journal::factory()->create(['is_featured' => false]);

    expect(Journal::featured()->count())->toBe(1);
});

it('returns site setting value with static get', function () {
    SiteSetting::create(['key' => 'test_key', 'value' => 'test_value']);

    expect(SiteSetting::get('test_key'))->toBe('test_value');
});

it('returns default when site setting not found', function () {
    expect(SiteSetting::get('nonexistent', 'fallback'))->toBe('fallback');
});
