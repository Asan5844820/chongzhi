<?php

declare (strict_types = 1);

namespace app\index\controller;

use app\common\model\Settings as s;
use app\common\model\User;
use app\common\model\Down;
use app\common\model\Wenjian;

class Index extends Base {

    public $s;

    public function __construct() {
        parent::__construct();
        $this->s = new s;
    }

    public function index() {
        $wenjian=new Wenjian();
        $down=new Down();
        $uid= session('uid');
        $data=[];
        $data['a1']=$wenjian->where(['uid'=>$uid])->whereDay('addtime', date('Y-m-d'))->count();
        $data['a2']=$wenjian->where(['uid'=>$uid])->count();
        $data['a3']=$down->where(['uid'=>$uid])->whereDay('addtime', date('Y-m-d'))->count();
        $data['a4']=$down->where(['uid'=>$uid])->count();

        return view('', ['data' => $data]);
    }

}
