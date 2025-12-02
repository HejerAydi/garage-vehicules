<?php

use Illuminate\Support\Facades\Route;

// Page d'accueil = directement la liste des véhicules
Route::view('/vehicules/liste', 'vehicules.liste')->name('vehicules.liste');
Route::view('/vehicules/ajouter', 'vehicules.ajouter')->name('vehicules.ajouter');
Route::view('/vehicules/modifier/{id}', 'vehicules.modifier')->name('vehicules.modifier');

// Tu peux aussi faire que l'URL racine affiche directement la liste
Route::redirect('/', '/vehicules/liste');

// Optionnel : si tu veux garder la page welcome pour plus tard
// Route::get('/welcome', function () {
//     return view('welcome');
// });
