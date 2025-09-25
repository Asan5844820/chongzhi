<?php

declare (strict_types=1);

namespace app\common\model;


use think\Model;
use think\facade\Db;
class Order extends Model {

    public $show = [
        'status' => [
            0 => '待付款',
            1 => '待发货',
            2 => '已发货',
            3 => '已完成',
            4=>'已取消',
       
        ],
        'type'=>[
             0 => '顾客购买',
            1 => '店铺购买',
        ],
    ];
    public function fahuo($order){
        if(empty($order)||$order['status']!=1){
            return FALSE;
        }
        //发货
        $goods= Db::name('goods')->where(['id'=>$order['gid']])->find();
        if(!$goods||empty($goods['fahuo'])){
            return false;
        }
        $dl= Db::name('dl')->where(['id'=>$order['did']])->find();
        $user=Db::name('user')->where(['id'=>$order['uid']])->find();
        if(!$dl||empty($user)){
            return false;
        }
        $add=[
            'uid'=>$dl['id'],
            'username'=>$dl['name'],
             'utype'=>1,
            'tuid'=>$user['id'],
            'tusername'=>$user['username'],
             'tutype'=>0,
            'addtime'=>date('Y-m-d H:i:s'),
            'title'=>$goods['fahuo'],
            "content"=>$goods['fahuo'],
            'type'=>0, 
        ];
        $ret=Db::name('msg')->insert($add);
        if($ret){
            Db::name('order')->where(['id'=>$order['id']])->update(['status'=>2]);
        }
        return $ret;   
    }
}
