<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $tomorrow = Carbon::tomorrow();

        // Get tomorrow's menus with vote counts
        $menus = Menu::where('date', $tomorrow->toDateString())
            ->withCount('votes')
            ->get();

        // Check if user has already voted for tomorrow
        $userVote = Vote::where('user_id', Auth::id())
            ->where('vote_date', $tomorrow->toDateString())
            ->first();

        return view('user.dashboard', compact('menus', 'userVote'));
    }
}
