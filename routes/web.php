<?php

use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::get('/', [PostController::class,'index'])->name('posts.index');
//static routes en haut
Route::get('/posts',[PostController::class,'index'])->name('posts.index');
Route::get('/posts/create',[PostController::class,'create'])->name('posts.create');
Route::post('/posts',[PostController::class,'store'])->name('posts.store');
Route::get('/posts/{post}',[PostController::class,'show'])->name('posts.show');
Route::put('/posts/{post}',[PostController::class,'update'])->name('posts.update');
Route::delete('/posts/{post}',[PostController::class,'delete'])->name('posts.delete');
Route::get('/posts/{post}/edit',[PostController::class,'edit'])->name('posts.edit');
// Route::get('/posts/create',[PostController::class,'create'])->name('posts.create');



Route::get('/blog', function (Request $request) {

    $post = new Post();
    $post->title='Bonsoir';
    $post->description= 'Bonsoir laravel';
    $post->save();
    return $post;
});

// Route::get('/blog', function(Request $request){
//     return [
//         "nom"=>$_GET['nom']
//     ];
// });
