<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {

    Route::get('articles', ['as' => 'articles', 'uses' => 'CMS\ArticlesController@index']);
    Route::get('articles/{id}', ['as' => 'articles.show', 'uses' => 'CMS\ArticlesController@show']);
    Route::post('articles/{id}/toggle', ['as' => 'articles.toggle', 'uses' => 'CMS\ArticlesController@toggle']);

    Route::get('messages', ['as' => 'messages', 'uses' => 'CMS\ContactMessagesController@index']);
    Route::get('messages/{id}', ['as' => 'messages.show', 'uses' => 'CMS\ContactMessagesController@show']);
});
