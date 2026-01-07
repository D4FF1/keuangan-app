<?php

namespace App\Http\Controllers;

use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        return view('pages.kebutuhan-keinginan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'classification' => 'required|in:kebutuhan,keinginan',
        ]);

        $quizResult = QuizResult::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jawaban berhasil disimpan!',
            'data' => $quizResult
        ]);
    }

    public function stats()
    {
        $totalQuizzes = QuizResult::count();
        $needsCount = QuizResult::where('classification', 'kebutuhan')->count();
        $wantsCount = QuizResult::where('classification', 'keinginan')->count();

        return response()->json([
            'total' => $totalQuizzes,
            'needs' => $needsCount,
            'wants' => $wantsCount,
            'needs_percentage' => $totalQuizzes > 0 ? round(($needsCount / $totalQuizzes) * 100) : 0,
            'wants_percentage' => $totalQuizzes > 0 ? round(($wantsCount / $totalQuizzes) * 100) : 0,
        ]);
    }
}
