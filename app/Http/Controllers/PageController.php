<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function simulasi()
    {
        return view('simulasi');
    }

    public function budget()
    {
        // Contoh: jika hanya halaman statis
        return view('pages/budget');
    }

    public function tips()
    {
        return view('tips');
    }

    public function tracker()
    {
        return view('pages/tracker');
    }

    public function subscribe(Request $request)
    {
        // Logika subscribe, misal simpan email
        return back()->with('success', 'Berhasil subscribe!');
    }
}
