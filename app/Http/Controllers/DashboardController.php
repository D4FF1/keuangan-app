<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function quiz()
    {
        return view('pages.quiz');
    }

    public function needsWants()
    {
        return view('pages.kebutuhan-keinginan');
    }

    public function target()
    {
        return view('pages.target');
    }

    public function simulasi()
    {
        return view('pages.simulasi');
    }

    public function budget()
    {
        return view('pages.budget');
    }

    public function tips()
    {
        return view('pages.tips');
    }

    public function tracker()
    {
        return view('pages.tracker');
    }

    public function community()
    {
        return view('community.index');
    }
}
