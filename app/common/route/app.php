<?php

use think\facade\Route;


//---------------------
//栏目分类
Route::group('common', function () {
    Route::rule('uploads', 'Common/uploads');
     Route::get('uploadmax', 'Common/uploadmax');
     Route::post('uploadmax', 'Common/uploadmaxp');
  
});

