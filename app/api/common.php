<?php
// 这是系统自动生成的公共文件
use app\common\model\Settings;
function aa($a){
    print_r($a);exit;
}
if (!function_exists('settings')) {

    /**
     * 绑定一个类到容器
     * @param string|array $abstract 类标识、接口（支持批量绑定）
     * @param mixed        $concrete 要绑定的类、闭包或者实例
     * @return Container
     */
    function settings($name = '',$type=0) {
        $m = new Settings;
        $d=$m->where('name', $name)->find();
        $data="";
        switch ($type){
            case 0:
                $data=$d['value'];
                break;
            case 8:
                $data= empty($d['content'])?[]: explode(PHP_EOL,$d['content']);
                break;
        }
        
        return $data;
    }

}


function get_ip() {
    $ip = false;
    if (!empty($_SERVER["HTTP_CLIENT_IP"])) {
        $ip = $_SERVER["HTTP_CLIENT_IP"];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(", ", $_SERVER['HTTP_X_FORWARDED_FOR']);
        if ($ip) {
            array_unshift($ips, $ip);
            $ip = FALSE;
        }
        for ($i = 0; $i < count($ips); $i++) {
            if (!eregi("^(10│172.16│192.168).", $ips[$i])) {
                $ip = $ips[$i];
                break;
            }
        }
    }
    return ($ip ? $ip : $_SERVER['REMOTE_ADDR']);
}
function array_kv($d, $key = 'id', $val = 'name') {
    $data = [];
    foreach ($d as $v) {
        $data[$v[$key]] = $v[$val];
    }
    return $data;
}

function chulitime($a){
    $time=time()- strtotime($a);
    $y=365*24*60*60;
    $m=30*24*60*60;
    $d=24*60*60;
    $h=60*60;
    $i=60;
    
    if($time/$y>=1){
        return floor($time/$y).'年前'; 
    }
    if($time/$m>=1){
        return floor($time/$m).'月前'; 
    }
    if($time/$d>=1){
        return floor($time/$d).'天前'; 
    }
     if($time/$h>=1){
        return floor($time/$d).'小时前'; 
    }
    if($time/$i>=1){
        return floor($time/$d).'分钟前'; 
    }
    
    
    return "刚刚";
    
    
    
}