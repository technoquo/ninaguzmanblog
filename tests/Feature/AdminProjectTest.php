<?php

use App\Models\Journal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('lists projects', function () {
    Journal::factory()->count(3)->create();

    $this->get(route('admin.projects.index'))
        ->assertSuccessful()
        ->assertViewHas('projects');
});

it('shows create form', function () {
    $this->get(route('admin.projects.create'))
        ->assertSuccessful();
});

it('stores a new project', function () {
    $this->post(route('admin.projects.store'), [
        'title' => 'Test Project',
        'description' => 'A description',
        'sort_order' => 1,
        'is_featured' => 0,
        'is_published' => 1,
    ])->assertRedirect(route('admin.projects.index'));

    $this->assertDatabaseHas('projects', ['title' => 'Test Project', 'slug' => 'test-project']);
});

it('stores a project with cover image', function () {
    Storage::fake('public');

    $this->post(route('admin.projects.store'), [
        'title' => 'With Image',
        'cover_image' => UploadedFile::fake()->image('cover.jpg'),
        'sort_order' => 0,
        'is_featured' => 0,
        'is_published' => 1,
    ])->assertRedirect(route('admin.projects.index'));

    $project = Journal::where('title', 'With Image')->first();
    expect($project->cover_image)->not->toBeNull();
    Storage::disk('public')->assertExists($project->cover_image);
});

it('shows edit form', function () {
    $project = Journal::factory()->create();

    $this->get(route('admin.projects.edit', $project))
        ->assertSuccessful()
        ->assertViewHas('project');
});

it('updates a project', function () {
    $project = Journal::factory()->create();

    $this->put(route('admin.projects.update', $project), [
        'title' => 'Updated Title',
        'slug' => $project->slug,
        'sort_order' => 5,
        'is_featured' => 1,
        'is_published' => 1,
    ])->assertRedirect(route('admin.projects.index'));

    expect($project->fresh()->title)->toBe('Updated Title');
});

it('deletes a project', function () {
    $project = Journal::factory()->create();

    $this->delete(route('admin.projects.destroy', $project))
        ->assertRedirect(route('admin.projects.index'));

    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});

it('validates required title on store', function () {
    $this->post(route('admin.projects.store'), [
        'title' => '',
        'is_featured' => 0,
        'is_published' => 0,
    ])->assertSessionHasErrors('title');
});
