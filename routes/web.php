<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\StripeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/volunteers', 'App\Http\Controllers\VolunteerController@index')->name('volunteers.index');
    Route::get('volunteers/{id}', 'App\Http\Controllers\VolunteerController@show')->name('volunteers.show');
    Route::delete('volunteers/{id}', 'App\Http\Controllers\VolunteerController@destroy')->name('volunteers.destroy');
});
Route::resource('post', 'App\Http\Controllers\PostController');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

require __DIR__ . '/auth.php';
Route::get('/partenair', function () {
    return view('partenaire');
});
Route::get('/quiNousSomme', function () {
    return view('quiNousSomme');
});

Route::get('/Cequenousfaisons', function () {
    return view('Cequenousfaisons');
});
Route::get('/Noussoutenir', function () {
    return view('Noussoutenir');
});
Route::get('/donation', function () {
    return view('donation');
});
Route::get('/team', function () {
    return view('team');
});

Route::post('/donation/process', 'App\Http\Controllers\DonationController@process')->name('donation.process');

// web.php

Route::get('/posts/{post}/comment', [PostController::class, 'showCommentForm'])->name('posts.commentForm');
Route::post('/posts/{post}/comment', [PostController::class, 'submitComment'])->name('posts.submitComment');
Route::post('/volunteers', 'App\Http\Controllers\VolunteerController@store')->name('volunteers.store');

Route::get('stripe', [StripeController::class, 'stripe']);
Route::post('stripe', [StripeController::class, 'stripePost'])->name('stripe.post');
Route::resource('jobs', 'App\Http\Controllers\JobsController');
