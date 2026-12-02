<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group([
    'as' => 'api.',
    'namespace' => $namespace,
    'middleware' => ['api'],
], function () {
    Route::get('/', 'SettingController@health')->name('health');

    // portal auth
    Route::group(['namespace' => 'Portal'], function () {
        include_once app_path('Laravel/Routes/Api/Portal/Auth.php');
    });

    // backoffice auth
    Route::group([
        'as' => 'admin.',
        'namespace' => 'Backoffice',
        'prefix' => 'admin',
    ], function () {
        include_once app_path('Laravel/Routes/Api/Backoffice/Auth.php');
    });

    // profile
    Route::group(['middleware' => 'api.auth'], function () {
        Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
            Route::post('info', ['as' => 'info', 'uses' => 'ProfileController@show']);
        });
        // article crud
        include_once app_path('Laravel/Routes/Api/Article.php');
    });
});
