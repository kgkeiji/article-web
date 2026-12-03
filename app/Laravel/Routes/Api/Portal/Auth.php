<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => "auth", 'as' => 'auth.'], function () {
    Route::post('register', ['as' => 'register', 'uses' => 'Portal\AuthenticationController@register']);
    Route::post('login', ['as' => 'login', 'uses' => 'Portal\AuthenticationController@login']);
});

Route::group(['prefix' => "auth", 'as' => 'auth.', 'middleware' => 'api.auth'], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'Portal\AuthenticationController@logout']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'Portal\AuthenticationController@refresh_token']);
    Route::post('check-login', ['as' => 'check_login', 'uses' => 'Portal\AuthenticationController@check_login']);
});
