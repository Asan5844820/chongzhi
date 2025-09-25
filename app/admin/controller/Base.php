<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\admin\controller;

use app\admin\model\Admin_menu;
use app\admin\model\Settings;
use think\facade\View;
use think\exception\HttpResponseException;
use think\facade\Lang;

/**
 * Description of Base
 *
 * @author Administrator
 */
class Base {

    public function __construct(\think\App $app = null) {
        $this->run();
    }

    public function run() {
        //系统配置
        $m = new Settings;
        $a = $m->field('name,value')->select();
        $a = array_kv($a, 'name', 'value');
        if(!cookie('lang')){
             Lang::setLangSet('zh-cn');
             cookie('lang','zh-cn');
        }
        // Lang::setLangSet('zh-cn');
        
        View::assign('settings', $a);
        View::assign('admin', session('admin'));
        View::assign('request_url', session('request_url'));
 
        View::assign('menulist', session('menulist'));
        //当前栏目
        $lanmu=new Admin_menu();
        $bs=$lanmu->where(['controller'=> strtolower(request()->controller()),'action'=> strtolower(request()->action())])->value('bs');
        View::assign('menubs',$bs);
        
        
    }

    /**
     * 操作成功跳转的快捷方法
     * @access protected
     * @param  mixed     $msg 提示信息
     * @param  string    $url 跳转的URL地址
     * @param  mixed     $data 返回的数据
     * @param  integer   $wait 跳转等待时间
     * @param  array     $header 发送的Header信息
     * @return void
     */
    protected function success($code = null, $msg = '', $url = null, $data = '', int $wait = 2, array $header = []) {
        if (is_null($url) && isset($_SERVER["HTTP_REFERER"])) {
            $url = $_SERVER["HTTP_REFERER"];
        } elseif ((int) $url == 1) {
            //不跳转
        } elseif ($url) {
            $url = (strpos($url, '://') || 0 === strpos($url, '/')) ? $url : app('route')->buildUrl($url);
        }

        $result = [
            'code' => $code,
            'f' => 1,
            'msg' => $msg,
            'data' => $data,
            'url' => $url,
            'wait' => $wait,
        ];

        $type = $this->getResponseType();
        if ($type == 'html') {
            $response = view(config('app.dispatch_success_tmpl'), $result);
        } else if ($type == 'json') {
            $response = json($result);
        }
        throw new HttpResponseException($response);
    }

    protected function error($code = null, $msg = '', $url = null, $data = '', int $wait = 2, array $header = []) {
        if (is_null($url) && isset($_SERVER["HTTP_REFERER"])) {
            $url = $_SERVER["HTTP_REFERER"];
        } elseif ((int) $url == 1) {
            //不跳转
        } elseif ($url) {
            $url = (strpos($url, '://') || 0 === strpos($url, '/')) ? $url : app('route')->buildUrl($url);
        }

        $result = [
            'code' => $code,
            'f' => 1,
            'msg' => $msg,
            'data' => $data,
            'url' => $url,
            'wait' => $wait,
        ];

        $type = $this->getResponseType();
        if ($type == 'html') {
            $response = view(config('app.dispatch_success_tmpl'), $result);
        } else if ($type == 'json') {
            $response = json($result);
        }
        throw new HttpResponseException($response);
    }

    /**
     * URL重定向  自带重定向无效
     * @access protected
     * @param  string         $url 跳转的URL表达式
     * @param  array|integer  $params 其它URL参数
     * @param  integer        $code http code
     * @param  array          $with 隐式传参
     * @return void
     */
    protected function redirect($url, $params = [], $code = 302, $with = []) {
        $response = Response::create($url, 'redirect');

        if (is_integer($params)) {
            $code = $params;
            $params = [];
        }

        $response->code($code)->params($params)->with($with);

        throw new HttpResponseException($response);
    }

    public function tishi($n = 0, $code = null, $msg = '', $u = '') {
        $a = [
            0 => 'error',
            1 => 'success'
        ];
        $a = $a[$n];
        $this->$a($code, $msg, $u);
    }

    /**
     * 获取当前的response 输出类型
     * @access protected
     * @return string
     */
    protected function getResponseType() {
        return 'html';
        return request()->isJson() || request()->isAjax() ? 'json' : 'html';
    }

}
