<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get("/users",function(){
    return "All users";
});
//http://127.0.0.1:8000/users
Route::get("/users/{id}",function($id){
    return "User id is: ".$id;
});
//http://127.0.0.1:8000/users/1
// Route::get("categories",
// [CategoryController::class,'index'])
// ->name("categories.index");

// Route::get("categories/create",
// [CategoryController::class,'create'])
// ->name("categories.create");

Route::resource("categories",CategoryController::class);
Route::resource("posts",PostController::class);

/*
syntx: Route::httpverb('uri', $collback);
HTTP verbs
1.get
2.post
3.put
4.patch
5.delete

*/
