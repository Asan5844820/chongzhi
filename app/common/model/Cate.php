<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;

class Cate extends Model {

    public $show = [
        'status' => [
            0 => '开启',
            1 => '关闭'
        ],
    ];

    public function getcate($id = 0, $w = []) {
        $data = [];
        $d = $this->where(['cid' => $id])->where($w)->select();
        foreach ($d as $k => $v) {
            $data[$v['id']]=$v['name'];
            $dd = $this->where(['cid' => $v['id']])->where($w)->select();
           foreach($dd as $v1){
                $data[$v1['id']]='--'.$v1['name'];
                $ddd = $this->where(['cid' => $v1['id']])->where($w)->select();
                 foreach($ddd as $v2){
                $data[$v2['id']]='----'.$v2['name'];
              
                
           }   
           }    
        }
        return $data;
    }
     public function getcate1($id = 0, $w = []) {
        $data = [];
        $d = $this->where(['cid' => $id])->where($w)->select();
        foreach ($d as $k => $v) {
         
            $data[]=$v;
            $dd = $this->where(['cid' => $v['id']])->where($w)->select();
           foreach($dd as $v1){
               $v1['name']='--'.$v1['name'];
                $data[]=$v1;
           }    
        }
        return $data;
    }
    public function getallcateids($ids){
        $arr=[];
        if(!is_array($ids)){
            $ids=[$ids];
        }
        foreach($ids as $v){
              $d = $this->where(['cid' => $v])->field('id')->column('id');
        }
        
    }

}
