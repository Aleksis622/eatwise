<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\UserProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = UserProfile::first();

        if (!$profile) {
            return view('profile');
        }

        $meals = Meal::latest()->get();

        $totals = [
            'water' => $meals->sum('water_ml'),
            'protein' => $meals->sum('protein'),
            'fat' => $meals->sum('fat'),
            'carbs' => $meals->sum('carbs'),
            'calories' => $meals->sum('calories'),
        ];

        return view('dashboard', compact('profile', 'meals', 'totals'));
    }
}