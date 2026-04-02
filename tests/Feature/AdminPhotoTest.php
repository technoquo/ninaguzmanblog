<?php

use App\Models\Photo;
use App\Models\Journal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('shows photo upload form', function () {
    $project = Journal::factory()->create();

    $this->get(route('admin.projects.photos.create', $project))
        ->assertSuccessful();
});

it('uploads photos to a project', function () {
    Storage::fake('public');
    $project = Journal::factory()->create();

    $this->post(route('admin.projects.photos.store', $project), [
        'photos' => [
            UploadedFile::fake()->image('photo1.jpg'),
            UploadedFile::fake()->image('photo2.jpg'),
        ],
    ])->assertRedirect(route('admin.projects.edit', $project));

    expect($project->photos)->toHaveCount(2);
});

it('shows photo edit form', function () {
    $photo = Photo::factory()->create();

    $this->get(route('admin.photos.edit', $photo))
        ->assertSuccessful();
});

it('updates a photo', function () {
    $photo = Photo::factory()->create();

    $this->put(route('admin.photos.update', $photo), [
        'caption' => 'New caption',
        'sort_order' => 10,
    ])->assertRedirect(route('admin.projects.edit', $photo->project_id));

    expect($photo->fresh()->caption)->toBe('New caption');
});

it('deletes a photo', function () {
    Storage::fake('public');
    $photo = Photo::factory()->create([
        'image' => UploadedFile::fake()->image('test.jpg')->store('photos/gallery/1', 'public'),
    ]);

    $this->delete(route('admin.photos.destroy', $photo))
        ->assertRedirect(route('admin.projects.edit', $photo->project_id));

    $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
});
