<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Goodsattr extends Model {

    public $show = [
        'status' => [
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ],
       
    ];
    public function getgoodsattr($id=0){

          $d=$this->where(['gid'=>$id])->order("name asc")->select();
        return $d;
        
        
        
        
        $d= $this->where(['gid'=>$id])->field("name")->group("name")->select();
        if(!$d){
            return [];
        }
        $list=[];
        foreach($d as $v){
            $arr=[
                'name'=>$v['name']
            ];
            $arr['data']=$this->where(['gid'=>$id,'name'=>$v['name']])->select();
            
            $list[]=$arr;
        }
    
        
        
        return $list;
        
    }


}
