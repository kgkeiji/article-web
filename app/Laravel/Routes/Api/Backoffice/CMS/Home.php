<?php

use Illuminate\Support\Facades\Route;

Route::post('home', ['as' => 'home.index', 'uses' => 'CMS\HomeController@index']);
Route::post('home/create', ['as' => 'home.store', 'uses' => 'CMS\HomeController@store']);
Route::get('home/info/{id}', ['as' => 'home.show', 'uses' => 'CMS\HomeController@show']);
Route::post('home/edit/{id}', ['as' => 'home.update', 'uses' => 'CMS\HomeController@update']);
Route::post('home/delete/{id}', ['as' => 'home.destroy', 'uses' => 'CMS\HomeController@destroy']);
Route::post('home/deleted', ['as' => 'home.deleted', 'uses' => 'CMS\HomeController@deleted']);
Route::post('home/restore/{id}', ['as' => 'home.restore', 'uses' => 'CMS\HomeController@restore']);
