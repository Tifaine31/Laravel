<?php

use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', function () {
    return view('contact'); // correspond à resources/views/contact.blade.php
});

Route::get('/contenu', function () {
    return view('contenu');
});

Route::get('/inscription', function () {
    return view('inscription');
});


Route::post('/inscription', function () {
    return 'Formulaire validé sans contrôle';
});

Route::post('/inscription', function () {

    return 'Votre email est ' . request('email');
}) ;


Route::post('/inscription', function () {
    return 'Votre mot de passe ' . request('mdp');
}) ;


Route::post('/inscription', function () {
    return 'Votre mot de passe confirmation est  ' . request('mdpConf');
}) ;
*/

use App\Http\Controllers\UserController;

// GET /inscription : affiche le formulaire
Route::get('/inscription', [UserController::class, 'create']);

// POST /inscription : traite le formulaire
Route::post('/inscription', [UserController::class, 'display']);

Route::get('/inscription', [UserController::class, 'create'])->name('inscription.create');
Route::post('/inscription', [UserController::class, 'display'])->name('inscription.submit');


use App\Http\Controllers\ContactController;

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'sendMail'])->name('contact.sendMail');




