<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Pl extends Model {

    public $show = [
        'status' => [
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ],
         'type' => [
            0 => '普通消息',
            1 => '图片',
            2 => '红包'
        ],
         'ptype' => [
            0 => '1v1',
            1 => '群消息',
  
        ],
    ];


}
