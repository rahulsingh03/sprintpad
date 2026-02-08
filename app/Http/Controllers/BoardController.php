<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Board;
use Illuminate\Support\Facades\Auth;

class BoardController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Boards/Index', [
            'boards' => Board::where('owner_id', Auth::id())->with('lists.cards')->get(),
        ]);
    }

    public function show($slug)
    {
        $board = Board::where('owner_id', Auth::id())->where('slug', $slug)->with('lists.cards')->firstOrFail();
        return Inertia::render('Boards/Show', [
            'board' => $board,
        ]);
    }
}
