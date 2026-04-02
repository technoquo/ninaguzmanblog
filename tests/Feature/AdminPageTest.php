<?php

use App\Models\Page;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('shows page edit form', function () {
    $page = Page::factory()->create(['slug' => 'commissions']);

    $this->get(route('admin.pages.edit', 'commissions'))
        ->assertSuccessful()
        ->assertViewHas('page');
});

it('updates a page', function () {
    $page = Page::factory()->create(['slug' => 'commissions']);

    $this->put(route('admin.pages.update', 'commissions'), [
        'title' => 'Updated Commissions',
        'body' => '<p>New content</p>',
    ])->assertRedirect(route('admin.pages.edit', 'commissions'));

    expect($page->fresh()->title)->toBe('Updated Commissions');
});
