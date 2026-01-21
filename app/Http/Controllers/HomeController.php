<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use App\Models\GameResult;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     */
    public function index()
    {
        // Get categories with question count
        $categories = Category::withCount('questions')->get();
        
        // Get top 5 players
        $topPlayers = User::orderBy('total_score', 'desc')
            ->limit(5)
            ->get();
        
        // Statistics
        $stats = [
            'totalQuestions' => Question::count(),
            'totalUsers' => User::count(),
            'totalGames' => GameResult::count(),
            'totalCategories' => Category::count(),
        ];
        
        // PASTIKAN INI: view('welcome') BUKAN view('home')
        return view('welcome', array_merge(compact('categories', 'topPlayers'), $stats));
    }

    /**
     * Show leaderboard page.
     */
    public function leaderboard()
    {
        $players = User::orderBy('total_score', 'desc')
            ->paginate(20);
            
        return view('leaderboard', compact('players'));
    }

    /**
     * Show user profile page.
     */
    public function profile()
    {
        $user = auth()->user();
        $recentGames = $user->gameResults()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        return view('profile', compact('user', 'recentGames'));
    }
}