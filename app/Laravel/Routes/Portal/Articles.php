<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles', 'as' => 'articles.'], function () {

    Route::get('/', ['as' => 'index', 'uses' => 'ArticlesController@index']);

    Route::get('create', ['as' => 'create', 'uses' => 'ArticlesController@create']);
    Route::post('create', ['as' => 'store', 'uses' => 'ArticlesController@store']);

    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'ArticlesController@edit']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'ArticlesController@update']);

    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'ArticlesController@delete']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'ArticlesController@restore']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'ArticlesController@show']);
});
