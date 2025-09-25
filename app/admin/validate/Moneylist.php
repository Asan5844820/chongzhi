<?php

namespace app\admin\validate;

use think\Validate;

class Moneylist extends Validate {

    protected $rule = [
        'name' => ['chsAlphaNum', 'min' => 2, 'max' => 20],
        'desction' => ['chsAlphaNum', 'min' => 2, 'max' => 50],
         'bl' => ['float', 'between' => '0,100'],
         'trans_bl' => ['float', 'between' => '0,100'],
         'cash_bl' => ['float', 'between' => '0,100'],
        'dw'=>[ 'min' => 1, 'max' => 10],
        'img'=>['url'],
    ];
    protected $message = [
        'name.chsAlphaNum' => 'very_adminrole_name',
        'desction.chsAlphaNum' => 'very_settings_desction',
        'bl.float'=>'very_moneylist_bl',
        'trans_bl.float'=>'very_moneylist_trans_bl',
         'trans_bl.float'=>'very_moneylist_trans_bl',
        'cash_bl.between'=>'very_moneylist_cash_bl',
         'cash_bl.between'=>'very_moneylist_cash_bl',
        'dw.min'=>'very_moneylist_dw',
         'dw.max'=>'very_moneylist_dw',
         'img.url'=>'very_img',
    ];
    protected $scene = [
        'edit' => ['name', 'desction','bl','trans_bl','cash_bl','dw','img'],
    ];
    public $yz = [
        'edit' => ['name', 'desction'],
    ];

}
