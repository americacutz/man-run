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
Route::get('game1/record/', 'ApiController@get_Record');
Route::put('game1/record/save', 'ApiController@save_Record');
Route::put('/game1/login','ApiloginController@login');
Route::post('/game1/estado','ApiController@save_estado');
Route::get('/game1/estado/get','ApiController@get_estado');
Route::put('/game1/estado/destroy','ApiController@destroy_estado');
