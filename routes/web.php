<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmailCampaignController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;


// Public Landing Page
Route::get('/', [SubscriberController::class, 'create'])->name('welcome');
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');

// Admin-only routes
Route::middleware(['auth', 'verified'])->group(function () {
 Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

      // Route to display the main tabbed dashboard
    Route::get('/dashboard', [EmailCampaignController::class, 'index'])
         ->name('dashboard');

    // Route to handle sending the email campaign
    Route::post('/campaigns', [EmailCampaignController::class, 'store'])
         ->name('campaigns.store');

    // Route for deleting a subscriber
    Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])
         ->name('subscribers.destroy');

    // You can also use a resource route if you plan to add more subscriber actions
    // Route::resource('subscribers', SubscriberController::class)->only(['destroy']);

});


require __DIR__.'/auth.php';
