<?php

declare (strict_types = 1);

namespace app\admin\controller;

use app\admin\controller\Base;

class Index extends Base {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
      
      /*  $data['a1'] = $wenjian->whereDay('addtime', date('Y-m-d'))->count();
        $data['a2'] = $wenjian->count();
        $data['a3'] = $down->whereDay('addtime', date('Y-m-d'))->count();
        $data['a4'] = $down->count();
*/
        $data=[];

        return view('index', ['data' => $data]);
    }

    public function welcome() {
        return view('');
    }

}
