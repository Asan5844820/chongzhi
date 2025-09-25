<?php

use think\facade\Route;

//首页
Route::group('Shouye', function () {
    Route::rule('index', 'shouye/index');
    Route::rule('init', 'shouye/init');
    Route::rule('login', 'shouye/login');
    Route::rule('about', 'shouye/about');
    Route::rule('uploads', 'shouye/uploads');

    //uploads
});
Route::group('dl', function () {
    Route::rule('index', 'dl/index');
     Route::rule('goods', 'dl/goods');
       Route::rule('addgoods', 'dl/addgoods');
        Route::rule('delgoods', 'dl/delgoods');
       
});

Route::group('goods', function () {
    Route::rule('info', 'goods/info');
    Route::rule('goodslist', 'goods/goodslist');
    Route::rule('showlist', 'goods/showlist');
    Route::rule('addorder', 'goods/addorder');
    Route::rule('catlist', 'goods/catlist');
});
Route::group('order', function () {
    Route::rule('info', 'order/info');
    Route::rule('prepay', 'order/prepay');
    Route::rule('pay', 'order/pay');
      Route::rule('paycheck', 'order/paycheck');
        Route::rule('upimg', 'order/upimg');
    
    Route::rule('orderlist', 'order/orderlist');
    Route::rule('orderqueren', 'order/orderqueren');
     Route::rule('orderquxiao', 'order/orderquxiao');
      Route::rule('orderquxiaod', 'order/orderquxiaod');
     Route::rule('orderlistshop', 'order/orderlistshop');
      Route::rule('orderfahuo', 'order/orderfahuo');
     
    
});
Route::group('pl', function () {
    Route::rule('index', 'pl/index');
    Route::rule('info', 'pl/info');
});

//user
Route::group('user', function () {
    Route::rule('index', 'user/index');
    Route::rule('info', 'user/info');
    Route::rule('userimg', 'user/userimg');
    Route::rule('update', 'user/update');
    Route::rule('uppasword', 'user/uppasword');
    Route::rule('upaddress', 'user/upaddress');
    Route::rule('msg', 'user/msg');
    Route::rule('msglist', 'user/msglist');
    Route::rule('msgadd', 'user/msgadd');
    Route::rule('recharge', 'user/recharge');
    Route::rule('cash', 'user/cash');
    Route::rule('recharged', 'user/recharged');
    Route::rule('cashd', 'user/cashd');
    Route::rule('moneylog', 'user/moneylog');
  Route::rule('fankui', 'user/fankui');
    Route::rule('adddl', 'user/adddl');
     Route::rule('dlinfo', 'user/dlinfo');
    //cash
});

//交易员
Route::group('trade', function () {
    Route::rule('index', 'trade/index');
    Route::rule('info', 'trade/info');
    Route::rule('add', 'trade/add');
    Route::rule('show', 'trade/show');
    Route::rule('order', 'trade/order');

    //uploads
});
