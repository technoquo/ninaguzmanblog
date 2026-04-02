<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateJournalRequest;
use App\Models\Journal;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function index(): View
    {

        return view('admin.journals.index', [
            'journals' => Journal::withCount('photos')->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.journals.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->cloudinary->upload($request->file('cover_image')->getRealPath(), 'ninagblog/covers');
        }

        Journal::create($data);

        return redirect()->route('admin.journals.index')->with('success', 'Project created.');
    }

    public function edit(Journal $journal): View
    {

        return view('admin.journals.edit', compact('journal'));
    }

    public function update(UpdateJournalRequest $request, Journal $journal): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($journal->cover_image) {
                $this->cloudinary->destroy($journal->cover_image);
            }
            $data['cover_image'] = $this->cloudinary->upload($request->file('cover_image')->getRealPath(), 'ninagblog/covers');
        }

        $journal->update($data);

        return redirect()->route('admin.journals.index')->with('success', 'Project updated.');
    }

    public function destroy(Journal $journal): RedirectResponse
    {
        if ($journal->cover_image) {
            $this->cloudinary->destroy($journal->cover_image);
        }

        foreach ($journal->photos as $photo) {
            $this->cloudinary->destroy($photo->image);
        }

        $journal->delete();

        return redirect()->route('admin.journals.index')->with('success', 'Project deleted.');
    }
}
