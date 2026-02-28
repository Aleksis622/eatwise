<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:brokastis,pusdienas,uzkodas,vakariņas',
            'water_ml' => 'required|numeric|min:0',
            'protein' => 'required|numeric|min:0',
            'fat' => 'required|numeric|min:0',
            'carbs' => 'required|numeric|min:0',
            'calories' => 'required|numeric|min:0',
        ]);

        Meal::create($validated);

        return redirect()->back()->with('success', 'Ēdiens pievienots!');
    }
}