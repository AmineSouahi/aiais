<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\VolunteerController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;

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
})->name('home');
Route::get('/donvir', function () {
    return view('donvir');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Temporary bridge routes pointing to existing public post management.
        Route::get('/news', function () {
            return redirect()->route('post.index');
        })->name('news.index');

        Route::get('/news/create', function () {
            return redirect()->route('post.create');
        })->name('news.create');

        Route::get('/news/{post}', function (Post $post) {
            return redirect()->route('post.show', $post);
        })->name('news.show');

        Route::get('/carousel', function () {
            return response('Gestion du carousel à venir.', 200);
        })->name('carousel.index');

        Route::get('/carousel/create', function () {
            return response('Ajout d\'image au carousel à venir.', 200);
        })->name('carousel.create');
    });




require __DIR__ . '/auth.php';




Route::get('/partenair', function () {
    return view('partenaire');
});

Route::get('/videos', function () {
    return view('videos');
});

Route::get('/Cequenousfaisons', function () {
    return view('Cequenousfaisons');
});
Route::get('/quiNousSomme', function () {
    return view('quiNousSomme');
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
Route::get('/donenligne', function () {
    return view('donenligne');
});
Route::get('/zakat', function () {
    return view('zakat');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/volunteers', 'App\Http\Controllers\VolunteerController@index')->name('volunteers.index');
    Route::get('volunteers/{id}', 'App\Http\Controllers\VolunteerController@show')->name('volunteers.show');
    Route::delete('volunteers/{id}', 'App\Http\Controllers\VolunteerController@destroy')->name('volunteers.destroy');
});

Route::post('/donation/process', 'App\Http\Controllers\DonationController@process')->name('donation.process');

// web.php

Route::post('/donate', [DonationController::class, 'createPayment'])->name('donation.create');
Route::get('/donation/success', [DonationController::class, 'success'])->name('donation.success');
Route::get('/donation/cancel', [DonationController::class, 'cancel'])->name('donation.cancel');
Route::get('/donation/failed', [DonationController::class, 'failed'])->name('donation.failed');

Route::get('/posts/{post}/comment', [PostController::class, 'showCommentForm'])->name('posts.commentForm');
Route::post('/posts/{post}/comment', [PostController::class, 'submitComment'])->name('posts.submitComment');
Route::post('/volunteers', 'App\Http\Controllers\VolunteerController@store')->name('volunteers.store');

Route::get('stripe', [StripeController::class, 'stripe']);
Route::post('stripe', [StripeController::class, 'stripePost'])->name('stripe.post');
Route::post('/donation/process', [DonationController::class, 'process'])->name('donation.process');
Route::get('/donation/callback', [DonationController::class, 'callback'])->name('cmi.callback');
Route::resource('jobs', 'App\Http\Controllers\JobsController');
Route::resource('post', 'App\Http\Controllers\PostController');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'ar'])) {
        app()->setLocale($locale);
        session()->put('locale', $locale);
    }
    return view('welcome');
});
