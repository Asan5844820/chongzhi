<?php

declare (strict_types = 1);

namespace app\common\model;

use app\common\model\Bag;
use app\common\model\Address;

use think\Model;

class User extends Model {

    public $show = [
        'status' => [
            0 => '正常',
            1 => '禁用',
       
        ],
         'sex' => [
            0 => '未知',
            1 => '男',
            2 => '女',
        ],
         'laiyuan' => [
            0 => '自己',
            1 => '机器人',
              2 => '平台',
        ],
         
       
    ];
      public function vip($id=0){
         $d=[];
         if($id>0){
             $m=new Vip();
             $d= $m->where(['id'=>$id])->find();
         }
         if($d){
             return $d['name'];
         }
        return '-';
    }
    public function userinfo($id=0){
        $data= $this->where(['id'=>$id])->find();
        if(!$data){
            return false;
        }
        $m=new Address();
        $d= $m->where(['uid'=>$id])->find();
        
        $d=[

            'username'=>$data['username'],
            'face'=>$data['face'],
             'tel'=>$data['tel'],
            'money'=>$data['money'],
            "code"=>$data['code'],
          
        ];
        return $d;
        
    }


}
