<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('home', [
            'journals' => Journal::published()->featured()
                ->with('photos')
                ->orderBy('sort_order')
                ->get(),
        ]);
    }
}
