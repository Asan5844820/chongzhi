<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Goods extends Model {

    public $show = [
        'status' => [
            0 => 'Available',
            1 => 'Removed'
        ],
       
    ];


}
