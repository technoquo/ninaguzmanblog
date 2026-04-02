<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(): View
    {
        return view('journal.index', [
            'journals' => Journal::published()
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function show(Journal $journal): View
    {
        abort_unless($journal->is_published, 404);

        return view('journal.show', [
            'journal' => $journal->load('photos'),
        ]);
    }
}
