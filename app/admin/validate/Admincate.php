<?php

namespace app\admin\validate;

use think\Validate;

class Admincate extends Validate {

    protected $rule = [
        'cid' => ['number'],
        'title' => ['chsAlphaNum', 'min' => 2,'max'=>8],
        'module'=>['chsAlphaNum'],
         'controller'=>['chsAlphaNum'],
         'action'=>['chsAlphaNum'],
        'level'=>['number']
    ];
    protected $message = [
        'cid.number' => 'very_admincate_cid',
        'title.chsAlphaNum' => 'very_admincate_title',
        'title.min' => 'very_admincate_title',
        'title.max' => 'very_admincate_title',
        'module.chsAlphaNum' => 'very_admincate_module',
        'controller.chsAlphaNum' => 'very_admincate_controller',
        'action.chsAlphaNum' => 'very_admincate_action',
       'level.number' => 'very_admincate_level',
    ];
    protected $scene = [
        'edit' => ['cid', 'title','module','controller','action','level'],
    ];
    public $yz=[
        'edit' => ['id','cid', 'title','module','controller','action','level'],
    ];
}
