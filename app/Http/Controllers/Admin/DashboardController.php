<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Vote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenus = Menu::count();
        $totalVotes = Vote::count();
        $todayVotes = Vote::whereDate('vote_date', today())->count();

        // Get upcoming menus with vote counts
        $upcomingMenus = Menu::where('date', '>=', today())
            ->withCount('votes')
            ->orderBy('date', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalMenus', 'totalVotes', 'todayVotes', 'upcomingMenus'));
    }
}
