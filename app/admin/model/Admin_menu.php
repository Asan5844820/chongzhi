<?php

declare (strict_types = 1);

namespace app\admin\model;

use think\Model;

/**
 * @mixin \think\Model
 */
class Admin_menu extends Model {

    public $show = [
        'status' => [
            0 => 'table_show_status_open',
            1 => 'table_show_status_close'
        ],
        'is_show' => [
            0 => 'table_show_status_hidden',
            1 => 'table_show_status_show'
        ],
    ];

    //
    public function catelist($cid = 0, $status = null) {
        $m = $this;
        $w = [];
        $data = [];
        $w['cid'] = $cid;
        if ($status != null) {
            $w['status'] = $status;
        }
        $d = $m->where($w)->field('id,cid,title')->order("id asc")->select();
        if ($d) {
            $d = $d->toArray();
            foreach ($d as $k => $v) {
                $w['cid'] = $v['id'];
                if ($d1 = $m->where($w)->field('id,cid,title')->order("id asc")->select()->toArray()) {
                    foreach ($d1 as $k1 => $v1) {
                        $w['cid'] = $v1['id'];
                        if ($d2 = $m->where($w)->field('id,cid,title')->order("id asc")->select()->toArray()) {
                            foreach ($d2 as $k2 => $v2) {
                                if ($d3 = $m->where($w)->field('id,cid,title')->order("id asc")->select()->toArray()) {
                                    $d2[$k2]['data'] = $d3;
                                }
                            }
                            $d1[$k1]['data'] = $d2;
                        }
                    }
                    $d[$k]['data'] = $d1;
                }
            }
        }
        return $d;
    }

    public function cate($pid = 0,$strr='') {
        $strr.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        static $child = []; // 定义存储子级数据数组
        $w = [
            'cid' => $pid
        ];
        $data = $this->where($w)->order("id asc")->select()->toArray();
        foreach ($data as $key => $value) {
            if ($value['cid'] == $pid) {
                $value['title']=$strr.$value['title'];
                $child[] = $value; // 满足条件的数据添加进child数组
                unset($data[$key]); // 使用过后可以销毁
                $this->cate($value['id'],$strr); // 递归调用，查找当前数据的子级
            }
        }
        return $child;
    }
//$w 二维数组
    public function formcate($pid = 0, $w = []) {
        $where = [];
        if ($w) {
            $where = $w;
        }
        $d = $this->where(['cid' => $pid, 'status' => 0])->where($where)->field('*')->order("level desc")->select()->toArray();
        $d = $this->formcatedata($d, $where);
        return $d;
    }

    public function formcatedata($d, $w) {
        foreach ($d as $k => $v) {
            $a = [];
            $d1 = $this->where(['cid' => $v['id'], 'status' => 0])->where($w)->field('*')->order("level desc")->select()->toArray();
            $d[$k]['data'] = $this->formcatedata($d1, $w);
        }
        return $d;
    }

    //更新上下级关系
    function update_edit($d, $data) {

        /* if ($d['cid'] == $data['cid']) {
          // return false;
          } */
        //上级
        $s = '';
        $dd = $this->get_cate_sj_list($data['id'], 'title');
        $s = implode('-', $dd);
        $n = count($dd);
        $data['code'] = $n;
        //更新下级
        $this->update_xiaji_edit($data['id'], $s, $n);
        //修改自己
        $data['desction'] = $s;
        $data['url'] = implode('/', array_filter([$data['module'], $data['controller'], $data['action']]));
        $shuju = $this->find($data['id']);
        $r = $shuju->save($data);
        return $r;
    }

    function get_cate_sj_list($id = 0, $name = 'title') {
        $d = [];
        $dd = $this->find($id);
        if ($dd && $dd['cid'] > 0) {
            $data = $this->find($dd['cid']);
            if ($data) {
                $ret = $this->get_cate_sj_list($data['id'], $name);
                $d = array_merge($d, $ret);
                $d[] = $data[$name];
            }
        }
        return $d;
    }

    function update_xiaji_edit($cid = 0, $s = '', $n = 0, $name = 'title') {
        $dd = $this->find($cid);
        $s.='-' . $dd[$name];
        $n++;
        $d = $this->where('cid', $cid)->select();
        foreach ($d as $k => $v) {
            $this->update_xiaji_edit($v['id'], $s, $n, $name);
            //修改自己
            $r = $v->save(['desction' => $s, 'code' => $n]);
        }
        return true;
    }
    function get_rolename($ids){
        $a=$this->where('id','in',$ids)->column('title');
        return implode(',', $a);
    }

}
