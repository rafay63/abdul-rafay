<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Models\Project;

Route::get('/', function () {
    return view('home');
});

Route::get('/projects', function () {
    $projects = Project::latest()->get();
    return view('projects', compact('projects'));
});

Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'store']);
