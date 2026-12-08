<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group(['as' => 'api.', 'namespace' => $namespace, 'middleware' => ['api'],], function () {
    Route::get('/', ['as' => 'health', 'uses' => 'SettingController@health']);
    Route::post('messagge', ['as' => 'messagge', 'uses' => 'MessageController@store']);
    include_once app_path('Laravel/Routes/Api/CMS.php');

    include_once app_path('Laravel/Routes/Api/Portal/Auth.php');

    Route::group(['middleware' => 'api.auth:api,user'], function () {
        include_once app_path('Laravel/Routes/Api/Article.php');
    });

    Route::group(['as' => 'admin.', 'namespace' => 'Backoffice', 'prefix' => 'admin',], function () {
        include_once app_path('Laravel/Routes/Api/Backoffice/Auth.php');

        Route::group(['middleware' => 'api.auth:admin-api'], function () {
            include_once app_path('Laravel/Routes/Api/Backoffice/UserManagement.php');
            include_once app_path('Laravel/Routes/Api/Backoffice/AdminManagement.php');

            Route::group(['namespace' => "CMS", 'prefix' => 'cms', 'as' => 'cms.'], function () {
                include_once app_path('Laravel/Routes/Api/Backoffice/Cms/About.php');
                include_once app_path('Laravel/Routes/Api/Backoffice/Cms/Contact.php');
                include_once app_path('Laravel/Routes/Api/Backoffice/Cms/Home.php');
            });
        });
    });
});
