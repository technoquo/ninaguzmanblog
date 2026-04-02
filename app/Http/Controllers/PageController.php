<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function commissions(): View
    {
        return view('pages.commissions', [
            'page' => Page::where('slug', 'commissions')->firstOrFail(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'page' => Page::where('slug', 'contact-cv')->firstOrFail(),
        ]);
    }
}
