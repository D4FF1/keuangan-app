<?php

namespace App\Http\Controllers;

use App\Models\Target;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    public function index()
    {
        $activeTargets = Target::where('is_completed', false)->get();
        $completedTargets = Target::where('is_completed', true)->latest()->take(5)->get();

        return view('pages.target', compact('activeTargets', 'completedTargets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'target_name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:0',
            'daily_savings' => 'required|numeric|min:0',
            'days_needed' => 'required|integer|min:0',
            'target_date' => 'nullable|date',
        ]);

        $target = Target::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Target berhasil disimpan!',
            'data' => $target
        ]);
    }

    public function complete($id)
    {
        $target = Target::findOrFail($id);
        $target->update(['is_completed' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Selamat! Target berhasil dicapai!'
        ]);
    }

    public function destroy($id)
    {
        $target = Target::findOrFail($id);
        $target->delete();

        return response()->json([
            'success' => true,
            'message' => 'Target berhasil dihapus!'
        ]);
    }
}
