<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    Route::post('home', ['as' => 'home.index', 'uses' => 'CMS\HomeController@index']);
    Route::post('home/create', ['as' => 'home.store', 'uses' => 'CMS\HomeController@store']);
    Route::get('home/info/{id}', ['as' => 'home.show', 'uses' => 'CMS\HomeController@show']);
    Route::post('home/edit/{id}', ['as' => 'home.update', 'uses' => 'CMS\HomeController@update']);
    Route::post('home/delete/{id}', ['as' => 'home.destroy', 'uses' => 'CMS\HomeController@destroy']);
    Route::post('home/deleted', ['as' => 'home.deleted', 'uses' => 'CMS\HomeController@deleted']);
    Route::post('home/restore/{id}', ['as' => 'home.restore', 'uses' => 'CMS\HomeController@restore']);

    Route::post('about', ['as' => 'about.index', 'uses' => 'CMS\AboutController@index']);
    Route::post('about/create', ['as' => 'about.store', 'uses' => 'CMS\AboutController@store']);
    Route::get('about/info/{id}', ['as' => 'about.show', 'uses' => 'CMS\AboutController@show']);
    Route::post('about/edit/{id}', ['as' => 'about.update', 'uses' => 'CMS\AboutController@update']);
    Route::post('about/delete/{id}', ['as' => 'about.destroy', 'uses' => 'CMS\AboutController@destroy']);
    Route::post('about/deleted', ['as' => 'about.deleted', 'uses' => 'CMS\AboutController@deleted']);
    Route::post('about/restore/{id}', ['as' => 'about.restore', 'uses' => 'CMS\AboutController@restore']);

    Route::post('contact', ['as' => 'contact.index', 'uses' => 'CMS\ContactController@index']);
    Route::post('contact/create', ['as' => 'contact.store', 'uses' => 'CMS\ContactController@store']);
    Route::get('contact/info/{id}', ['as' => 'contact.show', 'uses' => 'CMS\ContactController@show']);
    Route::post('contact/edit/{id}', ['as' => 'contact.update', 'uses' => 'CMS\ContactController@update']);
    Route::post('contact/delete/{id}', ['as' => 'contact.destroy', 'uses' => 'CMS\ContactController@destroy']);
    Route::post('contact/deleted', ['as' => 'contact.deleted', 'uses' => 'CMS\ContactController@deleted']);
    Route::post('contact/restore/{id}', ['as' => 'contact.restore', 'uses' => 'CMS\ContactController@restore']);
});
