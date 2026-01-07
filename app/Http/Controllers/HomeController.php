<?php

namespace App\Http\Controllers;

use App\Models\Simulation;
use App\Models\Target;
use App\Models\QuizResult;
use App\Models\TipsProgress;

class HomeController extends Controller
{
    public function index()
    {
        // Get stats for dashboard
        $stats = [
            'total_simulations' => Simulation::count(),
            'active_targets' => Target::where('is_completed', false)->count(),
            'completed_targets' => Target::where('is_completed', true)->count(),
            'quiz_attempts' => QuizResult::count(),
            'tips_completed' => TipsProgress::where('is_completed', true)->count(),
        ];

        return view('pages.home', compact('stats'));
    }
}
