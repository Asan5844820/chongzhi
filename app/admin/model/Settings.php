<?php

declare (strict_types = 1);

namespace app\admin\model;

use think\Model;

class Settings extends Model {

    public $show = [
        'cid_field' => [
            0 => '后台管理设置',
            
            1 => '用户设置',
            2 => '充值设置',
            3=>'提现设置',
             4=>'商品设置',
             5=>'广告设置',
             6=>'平台设置',
            
        ],
        'type_field' => [
            0 => '字符串',
            1 => '数字',
            3 => '开关',
            2 => '单选',
            4 => '多选',
           // 5 => '多选1个',
            6 => 'json 数组',
            7 => '图片',
           // 8 => '多图',
        ],
    ];

}
