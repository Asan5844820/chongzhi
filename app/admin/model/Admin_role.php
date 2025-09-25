<?php

declare (strict_types = 1);

namespace app\admin\model;

use think\Model;

class Admin_role extends Model {
    public $show=[
        'status'=>[
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ]
    ];
    public function getRlelist(){
        $a=$this->where(['status'=>0])->field('id,name')->select()->toArray();
        $a=array_kv($a,'id','name');
        return $a;
    }

    public function adminMenu(){
        return $this->hasMany(Admin_menu_cate::class,'id','mids');
    }

}
