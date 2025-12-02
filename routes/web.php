<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;


use App\Http\Middleware\Authenticate;
use App\Http\Middleware\EnsureUserIsAdmin;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('homepage');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware([Authenticate::class])->group(function () {

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

Route::get('/dashboard', [PostController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    Authenticate::class,
    EnsureUserIsAdmin::class,
])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/', function () {
        return view('admin.admin_panel');
    })->name('panel');

    // Users CRUD
    Route::get('/users', [UsersController::class, 'index'])->name('users');
    Route::get('/users/{user}/edit', [UsersController::class, 'edit'])->name('users.edit');
    Route::post('/users/{user}/edit', [UsersController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('users.delete');

});

Route::get('/profile', [ProfileController::class, 'showOwn'])
    ->middleware([Authenticate::class])
    ->name('profile');

// View any profile
Route::get('/profile/{user}', [ProfileController::class, 'show'])
    ->name('profile.view');

    // Create post
Route::get('/posts/create', [PostController::class, 'create'])
    ->middleware('auth')
    ->name('posts.create');

Route::post('/posts', [PostController::class, 'store'])
    ->middleware('auth')
    ->name('posts.store');

Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('posts.like');

Route::get('/posts/{post}/likers', [LikeController::class, 'likers'])
    ->name('posts.likers');

Route::get('/api/post/{post}', function (\App\Models\Post $post) {
    return [
        'post' => $post->load('user', 'topic'),
    ];
});

Route::get('/api/post/{post}/comments', function (\App\Models\Post $post) {
    return [
        'comments' => $post->comments()->with('user')->get()->map(function ($c) {
            return [
                'body' => $c->body,
                'time' => $c->created_at->diffForHumans(),
                'user' => [
                    'username' => $c->user->username,
                    'avatar' => $c->user->avatar,
                ]
            ];
        }),
    ];
});