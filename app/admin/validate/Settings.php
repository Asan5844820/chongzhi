<?php

namespace app\admin\validate;

use think\Validate;

class Settings extends Validate {

    protected $rule = [
        'title' => ['require', 'min' => 2, 'max' => 20],
        'name' => ['require', 'min' => 2, 'max' => 50],
        'desction' => ['require', 'min' => 2, 'max' => 50],
    ];
    protected $message = [
        'mids.regex' => 'error',
        'name.chsAlphaNum' => 'very_adminrole_name',
        'desction.chsAlphaNum' => 'very_settings_desction',
    ];
    protected $scene = [
        'edit' => ['name', 'desction'],
        'role' => ['mids'],
    ];
    public $yz = [
        'edit' => ['name', 'desction'],
    ];

}
