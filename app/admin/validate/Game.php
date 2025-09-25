<?php

namespace app\admin\validate;

use think\Validate;

class Game extends Validate {

    protected $rule = [
        'name' => ['require', 'chsAlphaNum'],
        'desction' => ['require', 'chsAlphaNum', 'min' => 2, 'max' => 20],
        'filename' => ['require', 'alpha', 'min' => 2, 'max' => 20],
        'www' => ['require', 'url'],
        'pay_type' => ['require'],
        'yunying_time' => ['require'],
        'db_host' => ['require'],
        'db_user' => ['require'],
        'db_pwd' => ['require'],
        'db_name' => ['require'],
        'db_port' => ['require'],
    ];
    protected $message = [
        'name.require' => 'very_admincate_title',
        'name.chsAlphaNum' => 'very_admincate_title',
        'desction.require' => 'very_settings_desction',
        'desction.chsAlphaNum' => 'very_settings_desction',
        'filename.require' => 'very_game_filename',
        'filename.alpha' => 'very_game_filename',
        'filename.min' => 'very_game_filename',
        'filename.max' => 'very_game_filename',
        'www.require' => 'very_game_www',
        'www.url' => 'very_game_www',
        'pay_type.require' => 'very_game_pay_type',
        'yunying_time.require' => 'very_game_yunying_time',
        'db_host.require' => 'very_game_db_host',
        'db_user.require' => 'very_game_db_user',
        'db_pwd.require' => 'very_game_db_pwd',
        'db_name.require' => 'very_game_db_name',
        'db_port.require' => 'very_game_db_port',
    ];
    protected $scene = [
        'edit' => ['name', 'desction', 'filename', 'www'],
    ];
    public $yz = [
        'edit' => ['name', 'desction'],
    ];

}
