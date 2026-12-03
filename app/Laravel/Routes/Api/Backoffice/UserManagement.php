<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'user-management', 'as' => 'user-management.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'UserManagementController@index']);

    Route::post('create', ['as' => 'store', 'uses' => 'UserManagementController@store']);

    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'UserManagementController@update']);

    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'UserManagementController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'UserManagementController@deleted']);

    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'UserManagementController@restore']);

    Route::post('info/{id}', ['as' => 'show', 'uses' => 'UserManagementController@show']);
});
