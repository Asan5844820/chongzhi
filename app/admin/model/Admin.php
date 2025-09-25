<?php

declare (strict_types = 1);

namespace app\admin\model;

use think\Model;
use app\admin\model\Admin_menu;
use app\common\model\Log;
use app\admin\model\Admin_role;

class Admin extends Model {

    public $show = [
        'status' => [
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ],
    ];

    //验证权限
    public function checkRole() {
        $s = false;
        $a = strtolower(request()->action());
        $m = strtolower(app('http')->getName());
        $c = strtolower(request()->controller());
        $am = new Admin_menu;
        session('request_url', implode('/', array_filter([$m, $c, $a])));
        if ($adminid = session('admin_id')) {
            $admin = $this->with('adminRole')->find($adminid);
            if ($admin->status != 0 || $admin->adminRole->status != 0) {
                return $s;
            }
            $mids = explode(',', $admin->adminRole->mids);
            //权限
            $w = [
                'module' => $m,
                'controller' => $c,
                'action' => $a,
                'status' => 0
            ];
            $d = $am->where($w)->find();
            if (!$d || !in_array($d['id'], $mids)) {
                return $s;
            }
            //获取栏目
            if (session('menulist')) {
                $admin_menu = session('menulist');
            } else {
                $admin_menu = $am->formcate(0, [['id', 'in', $admin->adminRole->mids], ['is_show', '=', 1]]);
                session('menulist', $admin_menu);
            }
            $s = TRUE;
        } else {
            if ($c == 'login') {
                $s = TRUE;
            }
        }
        return $s;
    }

    //denglu
    public function login($data) {
        $where = [
            'username' => $data['username'],
            'password' => md5($data['password'])
        ];
        $a = $this->where($where)->field('id,username,status,rid,login_num,img')->find();
        if (!$a || $a['status'] != 0) {
            return false;
        }
        //更新
        $data = [
            'login_time' => date('Y-m-d H:i:s'),
            'login_ip' => get_ip(),
            'login_num' => $a['login_num'] + 1
        ];
        $ret = $a->save($data);
        if ($ret) {
            //登录记录
            $log = new Log();
            $arr = [
                'uid' => $a['id'],
                'type' => 0,
                'utype'=>0,
                'addtime' => date('Y-m-d H:i:s'),
                'ip' => get_ip(),
                'username' => $a['username']
            ];
            $log->save($arr);
        }
        session('admin_id', $a['id']);
        session('admin_rid', $a['rid']);
        session('admin', $a);
        return true;
    }

    //关联模型
    public function adminRole() {
        return $this->hasOne(Admin_role::class, 'id', 'rid');
    }

}
