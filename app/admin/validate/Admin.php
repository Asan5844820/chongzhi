<?php

namespace app\admin\validate;

use think\Validate;

class Admin extends Validate {

    protected $rule = [
        'username' => ['require', 'regex' => '/^[a-zA-Z0-9]{3,8}$/'],
        'password' => ['require', 'regex' => '/^[a-zA-Z0-9]{3,8}$/'],
        'code' => [ 'chsAlphaNum' ,'max'=>20],
        'rid'=>['integer'],
    ];
    protected $message = [
        'username.require' => 'very_username',
        'password.require' => 'very_password',
        'username.regex' => 'very_username',
        'password.regex' => 'very_password',
        'code.chsAlphaNum'=>'vary_admin_code',
        'code.max'=>'vary_admin_code',
        'rid.integer'=>'vary_int',
    ];
    protected $scene = [
        'login' => ['username', 'password'],
        'edit'=>['username','code','rid'],
        'edit_pwd'=>['username','password','code','rid'],
       
    ];
}
