<?php

declare (strict_types = 1);

namespace app\index\middleware;
use app\common\model\Settings;


class IndexAuth {
    

    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next) {

          $settint=  new Settings;
         $s = $settint->where(['name' => 'WEB_STATUS'])->value('value');
         if ($s == 0) {
             
            return redirect('/error/404.html'); 
        }
       
        //判断是否登录
        if(session('uid')&&session('uid')>0){
           
            
        }else{
            //可以跳转到登录
             if(request()->controller()=='Login'){
                
            }else{
                return redirect((string)url('login/index'),302); 
            }
            
        }
        return $next($request);
    }

}
