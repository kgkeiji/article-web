<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles', 'as' => 'articles.'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
    Route::post('create', ['as' => 'store', 'uses' => 'ArticleController@store']);

    Route::group(['middleware' => ["api.exist:article", "api.exist:own_article"]], function () {
        Route::post('info', ['as' => 'show', 'uses' => 'ArticleController@show']);
        Route::post('edit', ['as' => 'update', 'uses' => 'ArticleController@update']);
        Route::post('delete', ['as' => 'destroy', 'uses' => 'ArticleController@destroy']);
        Route::post('restore', ['as' => 'restore', 'uses' => 'ArticleController@restore']);
    });
});
