<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    include_once app_path('Laravel/Routes/Api/Backoffice/CMS/Home.php');
    include_once app_path('Laravel/Routes/Api/Backoffice/CMS/About.php');
    include_once app_path('Laravel/Routes/Api/Backoffice/CMS/Contact.php');
});
