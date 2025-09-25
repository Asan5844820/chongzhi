<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Log extends Model {

    public $show = [
        'status' => [
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ],
       
    ];


}
