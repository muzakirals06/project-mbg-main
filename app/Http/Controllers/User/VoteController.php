<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VoteController extends Controller
{
    public function vote(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $tomorrow = Carbon::tomorrow();

        // Check if user has already voted for tomorrow
        $existingVote = Vote::where('user_id', Auth::id())
            ->where('vote_date', $tomorrow->toDateString())
            ->first();

        if ($existingVote) {
            // Update existing vote
            $existingVote->update([
                'menu_id' => $validated['menu_id'],
            ]);
            $message = 'Your vote has been updated successfully!';
        } else {
            // Create new vote
            Vote::create([
                'user_id' => Auth::id(),
                'menu_id' => $validated['menu_id'],
                'vote_date' => $tomorrow->toDateString(),
            ]);
            $message = 'Thank you for voting!';
        }

        return redirect()->route('user.dashboard')
            ->with('success', $message);
    }

    public function history()
    {
        $votes = Vote::where('user_id', Auth::id())
            ->with('menu')
            ->orderBy('vote_date', 'desc')
            ->paginate(10);

        return view('user.history', compact('votes'));
    }
}
