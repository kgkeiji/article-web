<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin-management', 'as' => 'admin-management.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'AdminManagementController@index']);

    Route::post('create', ['as' => 'store', 'uses' => 'AdminManagementController@store']);

    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'AdminManagementController@update']);

    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'AdminManagementController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'AdminManagementController@deleted']);

    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'AdminManagementController@restore']);

    Route::post('info/{id}', ['as' => 'show', 'uses' => 'AdminManagementController@show']);
});
