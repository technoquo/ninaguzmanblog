<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePhotoRequest;
use App\Http\Requests\UpdatePhotoRequest;
use App\Models\Photo;
use App\Models\Journal;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function create(Journal $journal): View
    {
        return view('admin.photos.create', compact('journal'));
    }

    public function store(StorePhotoRequest $request, Journal $journal): RedirectResponse
    {
        $files = $request->file('photos');
        $maxSort = $journal->photos()->max('sort_order') ?? 0;

        foreach ($files as $file) {
            $journal->photos()->create([
                'image' => $this->cloudinary->upload($file->getRealPath(), "ninagblog/gallery/{$journal->id}"),
                'sort_order' => ++$maxSort,
            ]);
        }

        return redirect()->route('admin.journals.edit', $journal)->with('success', 'Photos uploaded.');
    }

    public function edit(Photo $photo): View
    {
        return view('admin.photos.edit', compact('photo'));
    }

    public function update(UpdatePhotoRequest $request, Photo $photo): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->cloudinary->destroy($photo->image);
            $data['image'] = $this->cloudinary->upload(
                $request->file('image')->getRealPath(),
                "ninagblog/gallery/{$photo->journal_id}"
            );
        }

        $photo->update($data);

        return redirect()->route('admin.journals.edit', $photo->journal_id)->with('success', 'Photo updated.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {

        $journalId = $photo->journal_id;
        $this->cloudinary->destroy($photo->image);
        $photo->delete();

        return redirect()->route('admin.journals.edit', $journalId)->with('success', 'Photo deleted.');
    }
}
