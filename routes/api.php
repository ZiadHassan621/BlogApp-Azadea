<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;


//AuthController
Route::group(["prefix" => "auth"],function(){
Route::post('/register' ,[AuthController::class, 'register']);
Route::post('/login' ,[AuthController::class, 'login']);
Route::get('/profile' , [AuthController::class ,'me']);
Route::put('/profile' , [AuthController::class ,'update']);

Route::post('/logout',[AuthController::class ,'logout']);
Route::post('/token', [AuthController::class ,'refresh']);
});


Route::group(['middleware' => ['auth:api']], function (){
    // PostController
     Route::get('/posts',[PostController::class, 'index']); // all posts
     Route::post('/posts',[PostController::class, 'store']); // add post
     Route::get('/posts/{id}',[PostController::class, 'show']);  // view a specific post
     Route::put('/posts/{id}', [PostController::class, 'update']); // update post
     Route::delete('/posts/{id}' , [PostController::class , 'destroy']); // delete post


     // CommentController
     Route::get('/posts/{id}/comments', [CommentController::class , 'index']); // All commnets 
     Route::post('/posts/{id}/comments', [CommentController::class , 'store']); // Add Comments
     Route::put('/comments/{id}' , [CommentController::class , 'update']); // Update Comments
     Route::delete('/comments/{id}',[CommentController::class , 'destroy']); // delete Comments


     // LikeController
     Route::post('/posts/{id}/likes' ,[LikeController::class , 'likeorunlike']);

});


