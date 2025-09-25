<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Settings extends Model {

    public $show = [
        'cid_field' => [
            0 => 'page_settings_houtaishezhi',
            1 => 'page_settings_qiantaishezhi',
            2 => 'page_settings_gonggongshezhi',
            3=>'page_settings_pingtai',
        ],
        'type_field' => [
            0 => '字符串',
            1 => '数字',
            3 => '开关',
            2 => '单选',
            4 => '多选',
            5 => '多选1个',
            6 => 'json 数组',
            7 => '图片',
            8 => '多图',
        ],
    ];

}
