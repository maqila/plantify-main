<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetectionController;

Route::get('/', function () {
    return view('index');
});

Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/login', function () {
    return view('auth.login');
});

Route::middleware('apiAuth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    # Detection routes
    Route::get('/detection', [DetectionController::class, 'getUserPlants'])->name('user.plants');
    // Route for handling plant creation
    Route::post('/detection/plant/create', [DetectionController::class, 'createPlant'])->name('plant.create');
    // Route to show the image upload page (after plant is created)
    Route::get('/detection/upload/{plantId}', [DetectionController::class, 'showUploadPage'])->name('plant.upload');
    // Route for handling image upload and prediction
    Route::post('/detection/create', [DetectionController::class, 'uploadPlantImage'])->name('plant.image.upload');
    Route::get('/detection/history/{plantId}', [DetectionController::class, 'showHistory'])->name('detection.history');
    Route::post('/detection/predict', [DetectionController::class, 'predict'])->name('detection.predict');

    # About routes
    Route::get('/about', [AboutController::class, 'index'])->name('about');
    Route::get('/about-disease', [AboutController::class, 'disease'])->name('about.disease');

    # User routes
    Route::get('/user', [UserController::class, 'getUserDetail'])->name('user.detail');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('updateProfile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
