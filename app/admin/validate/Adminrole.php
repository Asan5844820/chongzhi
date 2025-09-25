<?php

namespace app\admin\validate;

use think\Validate;

class Adminrole extends Validate {

    protected $rule = [
        'mids' => ['regex' => '^[-,0-9 ]+$'],
        'name' => ['chsAlphaNum', 'min' => 2, 'max' => 8],
        'desction' => ['chsAlphaNum', 'min' => 2, 'max' => 20],
    ];
    protected $message = [
        'mids.regex' => 'error',
        'name.chsAlphaNum' => 'very_adminrole_name',
        'desction.chsAlphaNum' => 'very_adminrole_desction',
    ];
    protected $scene = [
        'edit' => ['name', 'desction'],
        'role' => ['mids'],
    ];
    public $yz = [
        'edit' => ['name', 'desction'],
    ];

}
