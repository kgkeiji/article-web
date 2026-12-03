<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group([
    'as' => 'api.',
    'namespace' => $namespace,
    'middleware' => ['api'],
], function () {
    Route::get('/', 'SettingController@health')->name('health');
    include_once app_path('Laravel/Routes/Api/CMS.php');

    // auth
    include_once app_path('Laravel/Routes/Api/Portal/Auth.php');
    // auth admin
    Route::group([
        'as' => 'admin.',
        'namespace' => 'Backoffice',
        'prefix' => 'admin',
    ], function () {
        include_once app_path('Laravel/Routes/Api/Backoffice/Auth.php');

        Route::group(['middleware' => 'api.auth:admin-api'], function () {
            include_once app_path('Laravel/Routes/Api/Backoffice/UserManagement.php');
            include_once app_path('Laravel/Routes/Api/Backoffice/AdminManagement.php');
            include_once app_path('Laravel/Routes/Api/Backoffice/CMS.php');
        });
    });

    // user
    Route::group(['middleware' => 'api.auth'], function () {
        Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
            Route::post('info', ['as' => 'info', 'uses' => 'ProfileController@show']);
        });
        // article crud
        include_once app_path('Laravel/Routes/Api/Article.php');
    });
});
