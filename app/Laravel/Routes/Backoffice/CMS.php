<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {

    Route::get('articles', ['as' => 'articles', 'uses' => 'CMS\ArticlesController@index']);
    Route::post('articles/{id}/toggle', ['as' => 'articles.toggle', 'uses' => 'CMS\ArticlesController@toggle']);

    Route::get('messages', ['as' => 'messages', 'uses' => 'CMS\ContactMessagesController@index']);
});
