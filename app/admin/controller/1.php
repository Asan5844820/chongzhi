<?php

declare (strict_types = 1);

namespace app\admin\controller;

use app\common\model\m66668888 as m;
use app\admin\controller\Base;

class m66668888 extends Base {
  public $m;
    public function __construct() {
        parent::__construct();
        $this->m = new m();
    }

    public function index() {
        $pram = request()->param();
        $where = [];
        if (isset($pram['name']) && !empty($pram['name'])) {
            $where[] = ['id|name', 'like', "%{$pram['name']}%"];
        }

        if (isset($pram['status']) && is_numeric($pram['status'])) {
            $where[] = ['status', '=', $pram['status']];
        }


        $page = isset($pram['page']) && $pram['page'] > 1 ? (int) $pram['page'] : 1;

        $data = $this->m->where($where)->page($page)->paginate(20);

        $page = $data->appends(request()->param())->render();

        $formdata = [
            //field, 名称，类型, 狂描述，select数组
                ['name', '名称|id', 'text', '游戏名称|id'],
                ['status', '状态', 'select', '状态','',model('common', 'user')->show['status']],
        ];

        $tabledata = [
            //字段，名称，类型，数组，宽度，是否增加数字增减
                ['id', 'ID', 0],
                ['name', '名称', 0],
                ['img', '头像', 1],
                ['desction', '描述', 0],
            //    ['paytype', '通用', 2, model('common', 'user')->show['is_tongyong'], 'width="75"'],
            ['is_money', '是否' . lang('jine_money'), 2, model('common', 'user')->show['is_money']],
                ['is_con', '是否' . lang('huanledou'), 2, model('common', 'user')->show['is_con']],
                ['allmoney', '描述', 0],
                ['allcon', '描述', 0],
                ['all_out', '总支出' . lang('jine_money'), 0],
                ['all_out1', '总支出' . lang('huanledou'), 0],
                ['addtime', '添加时间', 0],
                ['caozuo', '操作', 9, [1, 2], 'width="80"'],
        ];

        $data = [
            'data' => $data,
            'formdata' => $formdata,
            'tabledata' => $tabledata,
            'page' => $page,
            'pram' => $pram,
        ];
        return view('public/index', $data);
    }

    public function edit($id = 0) {
        $id= request()->get('id',0); 
        $d = $this->m->find($id);
       
        
        if (request()->ispost()) {
            $data = request()->post();
           
            if (empty($data['name'])) {
                return json(0, '名称不能为空');
            }
            if(empty($data['paytype'])){}
         $data['paytype']=empty($data['paytype'])?'':implode(',', array_values($data['paytype']));
            if ($id > 0) {
                $ret = $d->save($data);
            } else {
                 $data['addtime'] = date('Y-m-d H:i:s');
                unset($data['id']);
                $mm = new m();
                $ret = $mm->save($data);
            }
            //unset($data['id']);

            if ($ret) {
                return json(1, 'tishi_200_caozuo1');
            }
            return json(0, 'tishi_400_caozuo4');
        }

        $form = [
            'url' => url('edit', ['id' => $id]),
            'rowlist' => [
                    ['id', 'ID', 'hidden', $id],
                    ['name', '名称', 'text'],
                    ['desction', '备注', 'text'],
                   ['paytype', '支付方式', 'checkbox', 0, '', $pays],
                    ['img', 'logo', 'img'],
            ],
            'data' => $d];


        return view('public/edit', [
            'id' => $id,
            'data' => $d,
            'formdata' => $form
        ]);
    }

    public function update($id = 0, $add = 0) {
        $id= request()->get('id',0); 
        $add= request()->get('add',0); 
        if (request()->ispost()) {
            $data = request()->post();

            $d = $this->m->where(['id' => $id])->find();
            if (!$d) {
                return json(400, 'tishi_400_caozuo1');
            }
            if ($add == 1) {
                //增减值
                foreach ($data as $k => $v) {
                    $r = $d->save([$k => ($d[$k] + $v)]);
                }
            } else {
                $r = $d->save($data);
            }


            return $r ? json(1, 'tishi_200_caozuo3') : json(0, 'tishi_400_caozuo4');
        }
    }

    public function del($id = null) {
        $id= request()->get('id',null); 
        if ($id == 0) {
            $r = $this->m->delete(TRUE);
        } else {
            $d = $this->m->find($id);
            if (!$d) {
                return json(400, 'tishi_400_caozuo1');
            }
            $r = $this->m->where('id', $id)->delete(TRUE);
        }
        return $r ? json(1, 'tishi_200_caozuo4') : json(0, 'tishi_400_caozuo3');
    }

}
