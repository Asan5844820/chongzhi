<?php

declare (strict_types = 1);

namespace app\common\model;

use think\Model;
use think\facade\Db;

class Pay extends Model {

    public function yuePay($data = [], $type = 0) {
        $order = $data['order'];
        $user = $data['user'];
        $order = Db::name('order')->where(['id' => $order['id'], 'status' => 0])->find();
        if (!$order) {
            return false;
        }
        Db::startTrans();
        $money = $order['money'];
        $dl = [];
        if ($order['did']) {
            $dl = Db::name('dl')->where(['id' => $order['did']])->find();
        }
      

        try {
            // 执行数据库操作
            Db::name('user')->where('id', $user['id'])->update(['money' => Db::raw("money-{$money}")]);
            Db::name('order')->where('id', $order['id'])->update(['status' => 1, 'paytime' => date('Y-m-d H:i:s'), 'paytype' => $type]);
            if ($dl) {
                Db::name('dl')->where('id', $dl['id'])->update(['con' => Db::raw("con+{$money}")]);
                $add = [
                    'uid' => $dl['uid'],
                    'username' => $dl['username'],
                    'did' => $dl['id'],
                    'dname' => $dl['name'],
                    'money' => $order['money'],
                    'status' => 2,
                    'type' => 1,
                    'addtime' => date('Y-m-d H:i:s'),
                    'title' => '商品出售',
                    "content" => $order['gname']
                ];
                Db::name('moneylog')->insert($add);
            }
            $add = [
                'uid' => $user['id'],
                'username' => $user['username'],
                'money' => $order['money'],
                'type' => 0,
                'status' => 3,
                'addtime' => date('Y-m-d H:i:s'),
                'title' => '购买商品',
                "content" => $order['gname']
            ];
            Db::name('moneylog')->insert($add);

            // 提交事务
            Db::commit();
            return true;
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();

            // 处理异常
            return false;
        }
    }
    //订单取消，退款， type=0 为退到余额
    public function yueBack($data = [], $type = 0) {
        $order = $data['order'];
         $user = $data['user'];
        $order = Db::name('order')->where(['id' => $order['id']])->find();
        if($order['status']!=1){
            return false;
        }
        if (!$order) {
            return false;
        }
        Db::startTrans();
        $money = $order['money'];
        $dl = [];
        if ($order['did']) {
            $dl = Db::name('dl')->where(['id' => $order['did']])->find();
        }
      
        try {
            // 执行数据库操作
            Db::name('user')->where('id', $user['id'])->update(['money' => Db::raw("money+{$money}")]);
             Db::name('order')->where('id', $order['id'])->update(['status' => 4]);
        //    Db::name('order')->where('id', $order['id'])->update(['status' => 1, 'paytime' => date('Y-m-d H:i:s'), 'paytype' => $type]);
            if ($dl) {
                Db::name('dl')->where('id', $dl['id'])->update(['con' => Db::raw("con-{$money}")]);
                $add = [
                    'uid' => $dl['uid'],
                    'username' => $dl['username'],
                    'did' => $dl['id'],
                    'dname' => $dl['name'],
                    'money' => $order['money'],
                    'status' => 5,
                    'type' => 1,
                    'addtime' => date('Y-m-d H:i:s'),
                    'title' => '商品退款',
                    "content" => $order['gname']
                ];
                Db::name('moneylog')->insert($add);
            }
            $add = [
                'uid' => $user['id'],
                'username' => $user['username'],
                'money' => $order['money'],
                'type' => 0,
                'status' => 4,
                'addtime' => date('Y-m-d H:i:s'),
                'title' => '商品退货',
                "content" => $order['gname']
            ];
            Db::name('moneylog')->insert($add);

            // 提交事务
            Db::commit();
            return true;
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();

            // 处理异常
            return false;
        }
    }

}
