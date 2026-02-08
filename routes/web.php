<?php

use Illuminate\Support\Facades\Route;

// use App\Http\Controllers;
// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get("/","App\Http\Controllers\Post\IndexController@index")->name('index');
// Route::get("/change","App\Http\Controllers\Cange@index")->name('change');
// Route::get("/remove","App\Http\Controllers\Delete@index")->name('delete');
// Route::get("/show","App\Http\Controllers\Show@index")->name('show');
// Route::get("/store","App\Http\Controllers\Store@index")->name('store');
Route::get("/","App\Http\Controllers\HomeController@index")->name('index.php');
Route::group(
    ["namespace"=>"App\Http\Controllers\Post"],function(){
        Route::get("/post","HomeController");
        Route::post("/post/home","HomeController");
        Route::get("/post/show","IndexController");
        Route::get("/post/change","ChangeController");
        Route::get("/post/remove","DeleteController");
        Route::get("/post/show","ShowController");
        Route::get("/post/store","StoreController");
        Route::get("/post/add","AddController");
        Route::get("/post/quit","QuitController");
        Route::post("/post/show","VerifyController");
    }
);
