<?php

declare (strict_types = 1);

namespace app\admin\model;
use app\common\model\Member;

use think\Model;

class User extends Model {

    public $show = [
        'status' => [
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ],
        'sex' => [
            0 => '未知',
            1 => '男',
            2=>'女',
        ],
       
    ];
     public function vip($id=0){
         $d=[];
         if($id>0){
             $m=new Member();
             $d= $m->where(['id'=>$id])->find();
             
         }
         if($d){
             return $d['username'];
         }
         
        return '-';
    }

}
