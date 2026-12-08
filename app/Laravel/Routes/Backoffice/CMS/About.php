<?php

Route::group(['prefix' => 'about',  'as' => 'about.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AboutController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'AboutController@create']);
    Route::post('create', ['uses' => 'AboutController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AboutController@edit']);
    Route::post('edit/{id}', ['uses' => 'AboutController@update']);
    Route::delete('delete/{id}', ['as' => 'destroy', 'uses' => 'AboutController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'AboutController@restore']);
});
