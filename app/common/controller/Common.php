<?php

declare (strict_types = 1);

namespace app\common\controller;

use app\common\model\Settings;
use app\common\model\User;
class Common {

    public $Ms;

    public function __construct(\think\App $app = null) {
        $this->Ms = new Settings();
    }

    public function uploads($mm = 'img') {
          $mm= request()->get('mm','img');
        if (empty($mm)) {
            $mm = 'img';
        }

        if ($file = request()->file('file')) {

            $filepath = \think\facade\Filesystem::disk('public')->putFile("/uploads/" . $mm, $file);
            $m = $this->Ms->where('name', 'WEB_URL')->value('value');
            if ($filepath) {
                $filepath = str_replace('\\', '/', $filepath);
                $u = $m . "/" . $filepath;
                return json(1, 'success', ['url' => $u]);
            }
        }
        if ($files = request()->file('files')) {
            $data = [];
            foreach ($files as $k => $file) {
                $filepath = \think\facade\Filesystem::disk('public')->putFile("/uploads/" . $mm, $file);
                $m = $this->Ms->where('name', 'WEB_URL')->value('value');
                if ($filepath) {
                    $filepath = str_replace('\\', '/', $filepath);
                    $u = $m . "/" . $filepath;
                    $data[] = $u;
                }
            }
            return json(1, 'success', $data);
        }
        return json(0, 'error');
    }

    public function uploadmax($uid=0,$token='',$name='') {
        if($uid==0|| empty($token)){
            return; false;
        }
  
        
        
        
        print_r([$uid,$token,$name]);
        exit;

        
    }

}
