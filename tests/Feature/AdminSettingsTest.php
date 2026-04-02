<?php

use App\Models\SiteSetting;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    SiteSetting::create(['key' => 'site_name', 'value' => 'Test']);
    SiteSetting::create(['key' => 'email', 'value' => 'test@test.com']);
    SiteSetting::create(['key' => 'instagram', 'value' => '']);
    SiteSetting::create(['key' => 'copyright', 'value' => '']);
});

it('shows settings form', function () {
    $this->get(route('admin.settings.edit'))
        ->assertSuccessful()
        ->assertViewHas('settings');
});

it('updates settings', function () {
    $this->put(route('admin.settings.update'), [
        'site_name' => 'New Name',
        'email' => 'new@test.com',
        'instagram' => 'https://instagram.com/new',
        'copyright' => '2026 New',
    ])->assertRedirect(route('admin.settings.edit'));

    expect(SiteSetting::get('site_name'))->toBe('New Name');
    expect(SiteSetting::get('email'))->toBe('new@test.com');
});
