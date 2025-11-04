<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/posts', function() {
//     return view('posts');
// });

Route::get('/posts/{id?}', function(string $id = null ) {
    if ($id ) {
        return "<h1>Post ID is : $id</h1> " ;
    }
    else{
         return "<h1>NO Post Found with ID</h1>" . $id;
    }
    
    
});


Route::get('/posts/first-post', function() {
    return view('first-post');
});



Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
