<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function create()
    {
        $profile = UserProfile::first();

        if ($profile) {
            return redirect('/dashboard');
        }

        return view('profile');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'weight' => ['required', 'numeric', 'min:30', 'max:300'],
            'age' => ['required', 'integer', 'min:10', 'max:120'],
            'gender' => ['required', 'in:vīrietis,sieviete'],
        ]);

        UserProfile::updateOrCreate(
            ['id' => 1],
            [
                'weight' => $validated['weight'],
                'age' => $validated['age'],
                'gender' => $validated['gender'],
            ]
        );

        return redirect('/dashboard')->with('success', 'Profils veiksmīgi saglabāts!');
    }
}