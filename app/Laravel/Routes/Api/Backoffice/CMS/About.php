<?php

use Illuminate\Support\Facades\Route;

Route::post('about', ['as' => 'about.index', 'uses' => 'CMS\AboutController@index']);
Route::post('about/create', ['as' => 'about.store', 'uses' => 'CMS\AboutController@store']);
Route::get('about/info/{id}', ['as' => 'about.show', 'uses' => 'CMS\AboutController@show']);
Route::post('about/edit/{id}', ['as' => 'about.update', 'uses' => 'CMS\AboutController@update']);
Route::post('about/delete/{id}', ['as' => 'about.destroy', 'uses' => 'CMS\AboutController@destroy']);
Route::post('about/deleted', ['as' => 'about.deleted', 'uses' => 'CMS\AboutController@deleted']);
Route::post('about/restore/{id}', ['as' => 'about.restore', 'uses' => 'CMS\AboutController@restore']);
