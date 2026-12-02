<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    Route::get('articles', ['as' => 'articles', 'uses' => 'CMS\ArticlesController@index']);
    Route::post('articles', ['as' => 'articles.store', 'uses' => 'CMS\ArticlesController@store']);
    Route::post('articles/{id}/update', ['as' => 'articles.update', 'uses' => 'CMS\ArticlesController@update']);
    Route::post('articles/{id}/delete', ['as' => 'articles.delete', 'uses' => 'CMS\ArticlesController@delete']);
});
