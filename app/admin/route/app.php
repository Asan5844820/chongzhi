<?php

use think\facade\Route;

//管理员
Route::group('admin', function () {
    
    Route::rule('index', 'admin/index');
   
    //
});
