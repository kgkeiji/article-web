<?php

Route::group(['prefix' => 'home', 'as' => 'home.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'HomeController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'HomeController@store']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'HomeController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'HomeController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'HomeController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'HomeController@restore']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'HomeController@deleted']);
});
