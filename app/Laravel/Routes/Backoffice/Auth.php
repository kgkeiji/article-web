<?php

Route::group(['as' => 'auth.', 'middleware' => 'backoffice.guest'], function () {
    Route::get('login', ['as' => 'login', 'uses' => 'AuthenticationController@login']);
    Route::post('login', ['uses' => 'AuthenticationController@authenticate']);
});
