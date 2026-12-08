<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'user-management', 'as' => 'user-management.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'UserManagementController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'UserManagementController@create']);
    Route::post('/', ['as' => 'store', 'uses' => 'UserManagementController@store']);

    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'UserManagementController@edit']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'UserManagementController@update']);

    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'UserManagementController@delete']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'UserManagementController@restore']);

    Route::get('show/{id}', ['as' => 'show', 'uses' => 'UserManagementController@show']);
});
