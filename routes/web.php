<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResProductcontroller;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\post;

// Route::Get('/', [PostController::class, 'index'])->name('index');
// Route::Get('/create', [PostController::class, 'create'])->name('create');
// Route::post('store', [PostController::class, 'store'])->name('store');
// Route::Get('/edit/{id}', [PostController::class, 'edit'])->name('edit');
// Route::put('/update/{id}', [PostController::class, 'update'])->name('update');
// Route::delete('/delete/{id}', [PostController::class, 'destroy'])->name('destroy');
// Route::Get('/About', [PostController::class, 'About'])->name('About');



Route::resource('posts', PostController::class)->names([
    'index' => 'index',
    'create' => 'create',
    'store' => 'store',
    'show' => 'show',
    'edit' => 'edit',
    'update' => 'update',
    'destroy' => 'destroy',
]);


Route::get('/About', [PostController::class, 'About'])->name('About');



Route::fallback(function () {
    return view('Posts.error');
});


require __DIR__ . '/auth.php';
