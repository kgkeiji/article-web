<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => "auth", 'as' => 'auth.'], function () {
    Route::post('register', ['as' => 'register', 'uses' => 'User\AuthenticationController@register']);
    Route::post('login', ['as' => 'login', 'uses' => 'User\AuthenticationController@login']);
});

Route::group(['prefix' => "auth", 'as' => 'auth.', 'middleware' => 'api.auth'], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'User\AuthenticationController@logout']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'User\AuthenticationController@refresh_token']);
    Route::post('check-login', ['as' => 'check_login', 'uses' => 'User\AuthenticationController@check_login']);
});
