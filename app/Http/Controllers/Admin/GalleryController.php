<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePhotoRequest;
use App\Http\Requests\UpdatePhotoRequest;
use App\Models\Gallery;
use App\Models\Photo;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function create(Gallery $commission): View
    {
        return view('admin.photos.create', compact('commission'));
    }

    public function store(StorePhotoRequest $request, Project $commission): RedirectResponse
    {
        $files = $request->file('photos');
        $maxSort = $commission->photos()->max('sort_order') ?? 0;

        foreach ($files as $file) {
            $commission->photos()->create([
                'image' => $this->cloudinary->upload($file->getRealPath(), "ninagblog/gallery/{$commission->id}"),
                'sort_order' => ++$maxSort,
            ]);
        }

        return redirect()->route('admin.commissions.edit', $commission)->with('success', 'Photos uploaded.');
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
                "ninagblog/gallery/{$photo->commission_id}"
            );
        }

        $photo->update($data);

        return redirect()->route('admin.commissions.edit', $photo->commission_id)->with('success', 'Photo updated.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $commissionId = $photo->commission_id;
        $this->cloudinary->destroy($photo->image);
        $photo->delete();

        return redirect()->route('admin.commissions.edit', $commissionId)->with('success', 'Photo deleted.');
    }
}
