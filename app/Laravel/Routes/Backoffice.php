<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Backoffice";

Route::group(['as' => "backoffice.", 'namespace' => $namespace, 'prefix' => "admin", 'middleware' => ["web"]], function () {

    include_once app_path("Laravel/Routes/Backoffice/Auth.php");

    Route::group(['middleware' => "backoffice.auth"], function () {

        Route::get('/', ['as' => 'dashboard', 'uses' => 'MainController@index']);

        Route::get('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);

        include_once app_path("Laravel/Routes/Backoffice/UserManagement.php");
        include_once app_path("Laravel/Routes/Backoffice/AdminManagement.php");
        include_once app_path("Laravel/Routes/Backoffice/ProfileManagement.php");
        include_once app_path("Laravel/Routes/Backoffice/CMS.php");

        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);
        Route::group(['namespace' => "Cms",  'prefix' => 'cms',   'as' => 'cms.'], function () {
            include_once app_path('Laravel/Routes/Backoffice/CMS/About.php');
            include_once app_path('Laravel/Routes/Backoffice/CMS/Contact.php');
            include_once app_path('Laravel/Routes/Backoffice/CMS/Home.php');
        });
    });
});
