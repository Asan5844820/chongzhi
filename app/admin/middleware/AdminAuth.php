<?php

declare (strict_types = 1);

namespace app\admin\middleware;

use think\facade\Session;
use app\admin\model\Admin_menu;
use app\admin\model\Admin;

class AdminAuth {

    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next) {
       
        $ma = new Admin();
        $ret = $ma->checkRole();
        
        if (!$ret) {
            //跳转
            if(!request()->isPost()&&request()->isAjax()){
                return redirect((string)url('base/tishi',['n'=>0,'code'=>403,'msg'=>lang('tishi_403_caozuo1')])); // 关键代码
            }
            //如果是post 请求则返回无权限
            if (request()->isPost() || request()->isAjax()) {
                return json(403, 'tishi_403_caozuo');
            }
            if(request()->controller()=='Login'){
                
            }else{
                return redirect((string)url('login/login')); 
            }
        }
        return $next($request);
    }

}
