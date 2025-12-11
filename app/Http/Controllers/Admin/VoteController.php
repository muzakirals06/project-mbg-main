<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('creator')
            ->withCount('votes')
            ->orderBy('date', 'desc');

        // Filter by date if provided
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $menus = $query->paginate(10);

        return view('admin.votes.index', compact('menus'));
    }
}
