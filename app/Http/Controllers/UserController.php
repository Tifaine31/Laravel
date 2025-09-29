<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;


class UserController extends Controller
{


    public function create(): View
    {
        return view('inscription');
    }
    public function display(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|max:12|confirmed',
        ]);

        // Traitement après validation
        return back()->with('success', 'Inscription réussie !');
    }
}
