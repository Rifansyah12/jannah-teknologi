<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Portfolio;

class HomeController extends Controller
{
    public function index()
    {
        $teams = User::with('profile')->get();
        $portfolios = Portfolio::latest()->get();   

        return view('home', compact('teams', 'portfolios'));
    }
}
