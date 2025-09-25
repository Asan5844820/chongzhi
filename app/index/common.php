<?php

// 这是系统自动生成的公共文件
use app\common\model\Settings;

if (!function_exists('settings')) {

    /**
     * 绑定一个类到容器
     * @param string|array $abstract 类标识、接口（支持批量绑定）
     * @param mixed        $concrete 要绑定的类、闭包或者实例
     * @return Container
     */
    function settings($name = '') {
        $m = new Settings;
        return $m->where('name', $name)->value('value');
    }

}

function array_kv($d, $key = 'id', $val = 'name') {
    $data = [];
    foreach ($d as $v) {
        $data[$v[$key]] = $v[$val];
    }
    return $data;
}

function show_json($code = 0, $msg = 'error', $data = []) {
    $msg = $code == 1 && $msg == 'error' ? '操作成功' : $msg;
    echo json_encode([
        'code' => $code,
        'msg' => $msg,
        'data' => $data
    ]);
    exit;
}

function json_data($code = 0, $msg = '', $data = []) {
    return [
        'code' => $code,
        'msg' => $msg,
        'data' => $data
    ];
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
