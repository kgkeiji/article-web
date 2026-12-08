<?php

Route::group(['prefix' => 'contact', 'as' => 'contact.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'ContactController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'ContactController@store']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'ContactController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'ContactController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'ContactController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'ContactController@restore']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'ContactController@deleted']);
});
