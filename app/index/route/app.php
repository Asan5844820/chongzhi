<?php

use think\facade\Route;

Route::get('/', 'index/index/index');
//首页
Route::group('index', function () {
    Route::rule('index', 'index/index');

    //
});
Route::group('login', function () {
    Route::rule('index', 'login/index');
    Route::rule('login', 'login/login');
    Route::rule('loginout', 'login/loginout');
});

Route::group('wenjian', function () {
    Route::rule('index', 'wenjian/index');
    Route::rule('up', 'wenjian/up');
    Route::rule('edit', 'wenjian/edit');
     Route::rule('del', 'wenjian/del');
    Route::rule('upload', 'wenjian/upload');
      Route::rule('down', 'wenjian/down');
});
Route::group('user', function () {
    Route::rule('index', 'user/index');
    Route::rule('up', 'user/up');
    Route::rule('edit', 'user/edit');
     Route::rule('del', 'user/del');
});

