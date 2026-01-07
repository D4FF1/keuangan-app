<?php

namespace App\Http\Controllers;

use App\Models\TipsProgress;
use Illuminate\Http\Request;

class TipsController extends Controller
{
    public function index()
    {
        $progress = TipsProgress::all()->keyBy('tip_number');
        return view('pages/tips', compact('progress'));
    }

    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'tip_number' => 'required|integer|min:1|max:5',
            'is_completed' => 'required|boolean',
        ]);

        $progress = TipsProgress::updateOrCreate(
            ['tip_number' => $validated['tip_number']],
            ['is_completed' => $validated['is_completed']]
        );

        return response()->json([
            'success' => true,
            'data' => $progress
        ]);
    }

    public function addNote(Request $request, $tipNumber)
    {
        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $progress = TipsProgress::updateOrCreate(
            ['tip_number' => $tipNumber],
            ['notes' => $validated['notes']]
        );

        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil disimpan!',
            'data' => $progress
        ]);
    }

    public function stats()
    {
        $completedCount = TipsProgress::where('is_completed', true)->count();
        $totalTips = 5;
        $percentage = round(($completedCount / $totalTips) * 100);

        return response()->json([
            'completed' => $completedCount,
            'total' => $totalTips,
            'percentage' => $percentage
        ]);
    }
}
