<?php

Route::group(['prefix' => 'contact',  'as' => 'contact.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ContactController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'ContactController@create']);
    Route::post('create', ['uses' => 'ContactController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'ContactController@edit']);
    Route::post('edit/{id}', ['uses' => 'ContactController@update']);
    Route::delete('delete/{id}', ['as' => 'destroy', 'uses' => 'ContactController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'ContactController@restore']);
});
