<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

// 🔐 Login routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Redirect root ke posts (publik)
Route::get('/', fn() => redirect()->route('posts.index'));


/*
|--------------------------------------------------------------------------
| Public Routes (bisa diakses tanpa login)
|--------------------------------------------------------------------------
*/

// 📝 Daftar posting (semua user bisa lihat)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// 🔍 Lihat posting berdasarkan penulis
Route::get('/authors/{user}', function (User $user) {
    return view('posts-by-author', [
        'title' => 'Post by ' . $user->name,
        'user'  => $user,
        'posts' => $user->posts()->latest()->get(),
    ]);
})->name('author.posts');


/*
|--------------------------------------------------------------------------
| Authenticated Routes (hanya user login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // 🏠 Home page
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // 📤 Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // 🧑‍💻 Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');

    // 📞 Contact routes
    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    // ℹ️ About routes
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::post('/about', [AboutController::class, 'store'])->name('about.store');

    // 📝 Post management (CRUD hanya untuk user login)
    Route::resource('posts', PostController::class)->except(['index']);
});
