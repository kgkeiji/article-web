<?php

Route::group(['prefix' => 'admin-management', 'as' => 'admin_management.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AdminManagementController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'AdminManagementController@create']);
    Route::post('create', ['as' => 'store', 'uses' => 'AdminManagementController@store']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'AdminManagementController@show']);

    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'AdminManagementController@delete']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AdminManagementController@edit']);
    Route::post('edit/{id}', ['uses' => 'AdminManagementController@update']);
    Route::get('delete/{id}', ['as' => 'delete', 'uses' => 'AdminManagementController@delete']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'AdminManagementController@restore']);
});
