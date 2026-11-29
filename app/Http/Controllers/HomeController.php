<?php

namespace App\Http\Controllers;

use App\Models\Hotel;

class HomeController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with('roomTypes')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('hotels'));
    }
}
