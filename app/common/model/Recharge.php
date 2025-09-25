<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Recharge extends Model {

    public $show = [
        'status' => [
            0 => '待支付',
            1 => '已支付',
            2=>'已取消'
        ],
       
    ];


}
