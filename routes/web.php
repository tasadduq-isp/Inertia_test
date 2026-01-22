<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Inertia::render('Home');
});

// Route::get('/about', function () {
//     return Inertia::render('About',[
//         'title' => 'About Us as props'
//     ]);
// });

Route::inertia('/about', 'About', [
    'title' => 'About Us as props1'
]);