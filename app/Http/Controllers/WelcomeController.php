<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;


class WelcomeController extends Controller
{
    // Méthode publique qui retourne la vue welcome
    public function message(): View
    {
        return view('welcome');
    }
}
