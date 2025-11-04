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

Route::get('/posts/{id?}/comment/{commentID?}', function(string $id = null, string $commentID = null ) {
    if ($id ) {
        return "<h1>Post ID is : $id</h1>
        
        <h2>Comment ID is : $commentID</h2>"; ;
    }
    else{
         return "<h1>NO Post Found with ID</h1>" . $id;
    }
 
})->where('id', '[0-9]+')->where('commentID','[a-zA-Z0-9]+');



Route::get('/posts/first-post', function() {
    return view('first-post');
});

Route::get('/about-us',function(){
    return view('about-us');
})->name('about.us');

Route::get('/new-posts', function() {
    return view('posts');
})->name('our.posts');


Route::redirect('/posts','/new-posts', 302);

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');


Route::prefix('page')->group((function(){
     Route::get('e/about-us', function() {
    return "<h1>About Us page</h1>";
});

Route::get('/gallary', function() {
    return "<h1>Gallary page</h1>";
});

Route::get('/cards', function() {
    return "<h1>Cards page</h1>";
});

Route::get('/details', function() {
    return "<h1>Details page</h1>";
});

}));

Route::fallback((function(){
    return view('/errorpage');
}));



