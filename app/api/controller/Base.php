<?php

declare (strict_types = 1);

namespace app\api\controller;

use app\common\model\Settings as s;
use app\common\model\Common as mc;

class Base {

    public $s;
    public $mc;

    public function __construct(\think\App $app = null) {
        $this->s = new s;
        $this->mc = new mc;
        $this->run();
    }

    public function run() {
        $token = request()->header('token');
        $ret = $this->mc->verifyToken($token);
        if (!$ret) {
            
        }
        $did = request()->header('did');
        session('did', $did);
        $wid = request()->header('wid');
        session('wid', $wid);
        $s = $this->s->where(['name' => 'WEB_STATUS'])->value('value');

        if ($s != 'on') {
            echo json_encode(['code' => 406, 'msg' => '该平台已停用']);
            exit;
            return json(406, '该平台已停用');
        }
    }

}
