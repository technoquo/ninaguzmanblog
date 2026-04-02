<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommissionRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateCommissionRequest;
use App\Http\Requests\UpdateJournalRequest;
use App\Models\Gallery;
use App\Models\Journal;
use App\Services\CloudinaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommissionController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function index(): View
    {
        return view('admin.commissions.index', [
            'commissions' => Gallery::withCount('photos')->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.commissions.create');
    }

    public function store(StoreCommissionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Gallery::create($data);

        return redirect()->route('admin.commissions.index')->with('success', 'Gallery created.');
    }

   
    public function edit(Gallery $commission): View
    {
       // dd($commission);
        return view('admin.commissions.edit', compact('commission'));
    }

    public function update(UpdateCommissionRequest $request, Gallery $commission): RedirectResponse
    {
        $data = $request->validated();



        $commission->update($data);

        return redirect()->route('admin.commissions.index')->with('success', 'Gallery updated.');
    }

    public function destroy(Gallery $commission): RedirectResponse
    {

        foreach ($commission->photos as $photo) {
            $this->cloudinary->destroy($photo->image);
        }

        $commission->delete();

        return redirect()->route('admin.commissions.index')->with('success', 'Gallery deleted.');
    }
}
