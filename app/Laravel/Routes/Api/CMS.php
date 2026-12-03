<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'CMSController@home']);
    Route::get('about', ['as' => 'about', 'uses' => 'CMSController@about']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'CMSController@contact']);
});
