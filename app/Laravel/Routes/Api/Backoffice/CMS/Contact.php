<?php

use Illuminate\Support\Facades\Route;

Route::post('contact', ['as' => 'contact.index', 'uses' => 'CMS\ContactController@index']);
Route::post('contact/create', ['as' => 'contact.store', 'uses' => 'CMS\ContactController@store']);
Route::get('contact/info/{id}', ['as' => 'contact.show', 'uses' => 'CMS\ContactController@show']);
Route::post('contact/edit/{id}', ['as' => 'contact.update', 'uses' => 'CMS\ContactController@update']);
Route::post('contact/delete/{id}', ['as' => 'contact.destroy', 'uses' => 'CMS\ContactController@destroy']);
Route::post('contact/deleted', ['as' => 'contact.deleted', 'uses' => 'CMS\ContactController@deleted']);
Route::post('contact/restore/{id}', ['as' => 'contact.restore', 'uses' => 'CMS\ContactController@restore']);
