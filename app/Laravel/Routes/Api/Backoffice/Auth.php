<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'AuthenticationController@refresh_token']);
});

Route::group(['prefix' => 'auth', 'as' => 'auth.', 'middleware' => 'api.auth:admin_api'], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);
    Route::post('check-login', ['as' => 'check_login', 'uses' => 'AuthenticationController@check_login']);
});
