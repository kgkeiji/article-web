<?php

Route::group(['prefix' => 'home',  'as' => 'home.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'HomeController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'HomeController@create']);
    Route::post('create', ['uses' => 'HomeController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'HomeController@edit']);
    Route::post('edit/{id}', ['uses' => 'HomeController@update']);
    Route::delete('delete/{id}', ['as' => 'destroy', 'uses' => 'HomeController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'HomeController@restore']);
});
