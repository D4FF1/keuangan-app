<?php

namespace App\Http\Controllers;

use App\Models\Simulation;
use Illuminate\Http\Request;

class SimulasiController extends Controller
{
    public function index()
    {
        $lastSimulation = Simulation::latest()->first();
        return view('pages/simulasi', compact('lastSimulation'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_savings' => 'required|numeric|min:0',
            'weekly_result' => 'required|numeric',
            'monthly_result' => 'required|numeric',
            'semester_result' => 'required|numeric',
            'yearly_result' => 'required|numeric',
        ]);

        $simulation = Simulation::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Simulasi berhasil disimpan!',
            'data' => $simulation
        ]);
    }

    public function history()
    {
        $simulations = Simulation::latest()->take(10)->get();
        return response()->json($simulations);
    }
}
