<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


Route::resource('articles', 'ArticleAPIController')->only(['index','show']);
Route::resource('articles', 'ArticleAPIController')->only(['store','update','destroy'])->middleware('auth:api');

Route::resource('villes', 'VilleAPIController')->only(['index','show']);
Route::resource('villes', 'VilleAPIController')->only(['store','update','destroy'])->middleware('auth:api');

Route::resource('ville_images', 'VilleImageAPIController')->only(['index','show']);
Route::resource('ville_images', 'VilleImageAPIController')->only(['store','update','destroy'])->middleware('auth:api');

Route::resource('categories', 'CategoryAPIController')->only(['index','show']);
Route::resource('categories', 'CategoryAPIController')->only(['store','update','destroy'])->middleware('auth:api');

Route::resource('tags', 'TagsAPIController')->only(['index','show']);
Route::resource('tags', 'TagsAPIController')->only(['store','update','destroy'])->middleware('auth:api');