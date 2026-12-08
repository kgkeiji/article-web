<?php

Route::group(['prefix' => 'user-management', 'as' => 'user-management.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserManagementController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'UserManagementController@create']);
    Route::post('create', ['as' => 'store', 'uses' => 'UserManagementController@store']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'UserManagementController@show']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'UserManagementController@edit']);
    Route::post('edit/{id}', ['uses' => 'UserManagementController@update']);
    Route::get('delete/{id}', ['as' => 'delete', 'uses' => 'UserManagementController@delete']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'UserManagementController@restore']);
});
