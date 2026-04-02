<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('galleries.index');

//        return view('galleries.index', [
//            'galleries' => Gallery::published()
//                ->orderBy('sort_order')
//                ->get(),
//        ]);
    }

    public function show(Gallery $commission): View
    {
        abort_unless($commission->is_published, 404);

        return view('galleries.show', [
            'commission' => $commission->load('photos'),
        ]);
    }
}
