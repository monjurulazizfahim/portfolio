<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Skill;

class HomeController extends Controller
{
    public function index()
    {
        $about = About::first();

        $skills = Skill::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('about', 'skills'));
    }
}