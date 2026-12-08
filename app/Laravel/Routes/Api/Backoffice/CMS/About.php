<?php

Route::group(['prefix' => 'about', 'as' => 'about.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'AboutController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'AboutController@store']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'AboutController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'AboutController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'AboutController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'AboutController@restore']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'AboutController@deleted']);
});
