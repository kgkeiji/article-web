<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles', 'as' => 'articles.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'ArticleController@store']);
    Route::post('info/{id}', ['as' => 'show', 'uses' => 'ArticleController@show']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'ArticleController@update']);
    Route::post('delete/{id}', ['as' => 'destroy', 'uses' => 'ArticleController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'ArticleController@restore']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'ArticleController@deleted']);
});
