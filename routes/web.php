<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::controller(ThemeController::class)->name('theme.')->group(function () {
    Route::get('/', 'index')->name('index');

    Route::get('/category/{id}', 'category')->name('category');

    Route::get('/contact', 'contact')->name('contact');
    // Route::get('/singleblog', 'singleBlog')->name('singleBlog');

    // Route::get('/login', 'login')->name('login');
    // Route::get('register', 'register')->name('register');
});

Route::post('/subscriber/store', [SubscriberController::class, 'store'])
    ->name('subscriber.store');

Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

Route::get('/dashboard', function () {
    return view(view: 'theme.login');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Blogs Routes Resource
Route::get('/myblogs', [BlogController::class, 'myBlogs'])->name('blogs.myblogs');

Route::middleware('auth')->group(function () {
    Route::resource('blogs', BlogController::class);
});

require __DIR__ . '/auth.php';
