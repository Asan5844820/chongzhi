<?php
declare (strict_types = 1);
namespace app\common\model;

use think\Model;
use think\model\concern\Virtual;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Db;

class Common extends Model {
    use Virtual;
    public function get_n($table='',$w=[],$n='name'){
        $a=Db::name($table)->where($w)->value($n);
        return $a;
    }
    
    /**
     * 获取jwt生成的token,返回给前端
     * @return string
     */
    public function setToken($user) {
        //jwt载荷(负载)   格式如下非必须
        $payload = [
            'iss' => config('app.token.author'), //签发人(自定义该jwt编写人,官方字段:非必需)
            'iat' => time(), //签发时间(官方字段:非必需)
            'exp' => time() + config('app.token.chaoshi'), //过期时间(自定义设置7天后过期,官方字段:非必需)
            'nbf' => time(), //生效时间(在什么时间之后该jwt才可用,官方字段:非必需)
            'data' => $user, //自定义字段
                // 'refresh_token'=>"adsfsadfsadf"
        ];
        return $token = JWT::encode($payload, config('app.token.app_key'), config('app.token.algorithm'));
    }

    //前端携带token进行验证
    public function verifyToken($token) {
        if(empty($token)){
            return false;
        }
       
        try {
            //验证通过
            
            $result = JWT::decode($token, new Key(config('app.token.app_key'), config('app.token.algorithm')));
           
           
            if ($result) {
                $a = json_decode(json_encode($result->data), TRUE);
                $user = User::where(['token' => $a])->find();
                if ($user) {
                   // $token= $this->user_tokens();
                    //User::wehre('id',$user['id'])->update(['token'=>$token]);
                    //验证成功
                    session('userid',$user['id']);
                    session('token',$token);
                }else{
           
                    $token= $this->user_tokens();
                    // session('token',$token);
                }
                return TRUE;
            }
            return $result;
        } catch (\Exception $e) {
            //dump($e->getmessage());  //打印得到错误信息
            //令牌过期
            if ($e->getmessage() == 'Expired token') {
                return false;
            }
            //验证失败
            return false;
        }
    }

    public function user_tokens($n = 8) {
        $a = "qwertyuiopasdfghjklzxcvbnmQWERTYUIOPASDFGHJKLZXCVBNM0123456789";
        $a = str_split($a);
        $b = array_rand($a, $n);
        $s = '';
        foreach ($b as $k => $v) {
            $s .= $a[$v];
        }
        if (User::where(['token' => $s])->find()) {
            $s = $this->user_tokens();
        }
        return $s;
    }

}
