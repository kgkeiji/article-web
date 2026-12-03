<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    foreach (['home', 'about', 'contact'] as $page) {
        $controller = 'CMS\\' . ucfirst($page) . 'Controller@';

        Route::post($page, ['as' => $page . '.index', 'uses' => $controller . 'index']);
        Route::post($page . '/create', ['as' => $page . '.store', 'uses' => $controller . 'store']);
        Route::get($page . '/info/{id}', ['as' => $page . '.show', 'uses' => $controller . 'show']);
        Route::post($page . '/edit/{id}', ['as' => $page . '.update', 'uses' => $controller . 'update']);
        Route::post($page . '/delete/{id}', ['as' => $page . '.destroy', 'uses' => $controller . 'destroy']);
        Route::post($page . '/deleted', ['as' => $page . '.deleted', 'uses' => $controller . 'deleted']);
        Route::post($page . '/restore/{id}', ['as' => $page . '.restore', 'uses' => $controller . 'restore']);
    }
});
