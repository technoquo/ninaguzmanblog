<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Journal;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard.index', [
            'projectCount' => Journal::count(),
            'photoCount' => Photo::count(),
          //  'commisionCount' => Gallery::count(),
            'publishedCount' => Journal::published()->count(),
        ]);
    }
}
