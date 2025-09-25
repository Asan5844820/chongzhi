<?php

use app\common\model\Settings;
function aa($a){
    print_r($a);exit;
}

function bg($n) {
    $n = $n % 4;
    $s = '';
    switch ($n) {
        case 0:
            $s = 'success';
            break;
        case 1:
            $s = 'info';
            break;
        case 2:
            $s = 'warning';
            break;
        case 3:
            $s = 'danger';
            break;
    }
    return $s;
}

function l_c($d) {
    if (is_array($d)) {
        //数组
        $a = [];
        if (count($d) != count($d, 1)) {
            //默认二维数组
            foreach ($d as $k => $v) {
                $cc = [];
                foreach ($v as $key => $val) {
                    $cc[$key] = lang($val);
                }
                $a[$k] = $cc;
            }
        } else {
            //一维数组
            foreach ($d as $k => $v) {
                $a[$k] = lang($v);
            }
        }
    } else {
        //字符串
        $a = lang($d);
    }
    return $a;
}

// 这是系统自动生成的公共文件
function status($s, $d = [], $id = 0, $w = '', $u = '', $t = '') {
    //多语言切换
    $d = l_c($d);
    $color = [
        0 => 'btn-success',
        1 => 'btn-warning',
        2 => 'btn-danger',
        3 => 'btn-link',
       4=> ' btn-pink',
        5 => 'btn-yellow',
        6 => 'btn-cyan',
        7 => 'btn-purple',
        8 => 'btn-secondary',
    ];
    $a = '<div class="btn-group">
                <button class="btn btn-xs ' . $color[$s] . ' ">' . $d[$s] . '</button>
                <button class="btn  ' . $color[$s] . ' dropdown-toggle  btn-xs " data-toggle="dropdown">
                        <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">';
    $list = '';
    foreach ($d as $k => $v) {
        $a .= ' <li onclick="status(this)" data-t="' . $t . '" data-k="' . $k . '" data-u="' . $u . '"  data-w="' . $w . '" ><a  >   ' . $v . '</a></li>';
    }
    $a .= '</ul></div>';
    return $a;
}

function prant_biao($n = 0) {
    $s = '';
    $j = '├&nbsp;&nbsp;';
    for ($i = 0; $i < $n; $i++) {
        $s .= $j;
    }
    return $s;
}

function show_json($code = 0, $msg = 'error', $data = []) {
    $msg = $code == 1 && $msg == 'error' ? '操作成功' : $msg;
    echo json_encode([
        'code' => $code,
        'msg' => $msg,
        'data' => $data
    ]);
    exit;
}

function json_data($code = 0, $msg = '', $data = []) {
    return [
        'code' => $code,
        'msg' => $msg,
        'data' => $data
    ];
}

//table
function table_create($vo = [], $table = []) {
    $s = ' <tr>';
    foreach ($table as $k => $v) {
        $kd = isset($v[4]) ? $v[4] : '';
        if ($v[2] == 0) {
            $s .= "<td {$kd}>{$vo[$v[0]]}</td>";
        } elseif ($v[2] == 1) {
            $s .= "<td {$kd}><img style='width: auto; height: 50px;'  src='{$vo[$v[0]]}' /> </td>";
        } elseif ($v[2] == 2) {
            $arr = $v[3];
            $s .= "<td {$kd}>" . status($vo[$v[0]], $arr, $vo['id'], $v[0], url('update', ['id' => $vo['id']]), $_SERVER['REQUEST_URI']) . "</td>";
        } elseif ($v[2] == 3) {

            $name = model('common', 'common')->get_n($v[3][0], [$v[3][1] => $vo[$v[0]]], $v[3][2]);
           
            $s .= "<td {$kd}>{$name} </td>";
        } elseif ($v[2] == 4) {
            //点击修改数值
            $arr = $v[3];
            if (empty($arr)) {
                $s .= "<td {$kd}><button class='btn btn-w-xs btn-warning'>{$vo[$v[0]]}</button></td>";
            } else {

                $s .= "<td {$kd}><button  onclick='xiugaidata(this)' data-t='" . $_SERVER['REQUEST_URI'] . "' data-u='" . url('update', ['id' => $vo['id'], 'add' => 1]) . "' data-title='" . $v[1] . "' data-name='" . $v[0] . "' data-ids='" . $vo['id'] . "'   class='btn btn-w-xs btn-xs btn-warning'>{$vo[$v[0]]}</button></td>";
            }
        }  elseif ($v[2] == 5) {
            //
            $arr = $v[3];
            if (empty($arr)) {
                $s .= "<td {$kd}><button class='btn btn-w-xs btn-warning'>{$vo[$v[0]]}</button></td>";
            } else {

                $s .= "<td {$kd}><button  onclick='xiugaidata(this)' data-t='" . $_SERVER['REQUEST_URI'] . "' data-u='" . url('update', ['id' => $vo['id'], 'add' => 1]) . "' data-title='" . $v[1] . "' data-name='" . $v[0] . "' data-ids='" . $vo['id'] . "'   class='btn btn-w-xs btn-xs btn-warning'>{$vo[$v[0]]}</button></td>";
            }
        } elseif ($v[2] == 6) {
            //input 修改值
          //  $arr = $v[3];
            $s .= "<td {$kd}><button  onclick='xiugaidata1(this)' data-t='" . $_SERVER['REQUEST_URI'] . "' data-u='" . url('update', ['id' => $vo['id']]) . "' data-title='" . $v[1] . "' data-name='" . $v[0] . "' data-ids='" . $vo['id'] . "'   class='btn btn-xs btn-w-xs btn-warning'>{$vo[$v[0]]}</button></td>";
            
        } elseif ($v[2] == 7) {
            //多值展示
             $value=$vo[$v[0]];
             $str='';
             if($value){
                 $value= explode(',', $value);
                 foreach($value as $v1){
                     
                      $name = model('common', 'common')->get_n($v[3][0], [$v[3][1] =>$v1], $v[3][2]);
                     $str.='<button class="btn btn-xs btn-round btn-success">'.$name.'</button>';
                 }

                 
             }else{
                
             }
          
       
            $s .= "<td {$kd}>{$str} </td>";
      
            
        }elseif ($v[2] == 8) {
            //按钮跳转
            
         $str = ' <a class="btn btn-xs btn-default btn-round btn-success" href="' . url($v[3][1], ['id' => $vo['id']]) . '" title="'.$v[3][0].'" data-toggle="tooltip">'.$v[3][0].'</a>';
          
       
            $s .= "<td {$kd}>{$str} </td>";
      
            
        }elseif ($v[2] == 9) {
            $s .= '<td ' . $kd . '><div class="btn-group">';
            foreach ($v[3] as $vvv) {

                if ($vvv == 1) {
                    $s .= ' <a class="btn btn-xs btn-default" href="' . url('edit', ['id' => $vo['id']]) . '" title="编辑" data-toggle="tooltip"><i class="mdi mdi-pencil"></i></a>';
                } elseif ($vvv == 2) {
                    $s .= ' <a class="btn btn-xs btn-default" data-u="' . url('del', ['id' => $vo['id']]) . '"  onclick="tabledel(this)" data-t="' . $_SERVER['REQUEST_URI'] . '" title="删除" data-toggle="tooltip"><i class="mdi mdi-window-close"></i></a>';
                } elseif (is_array($vvv)) {
                    $s .= ' <a class="btn btn-xs btn-warning" href="' . url($vvv[1], ['id' => $vo['id']]) . '"   data-t="' . $_SERVER['REQUEST_URI'] . '" title="' . $vvv[0] . '" data-toggle="tooltip">' . $vvv[0] . '</a>';
                }
            }
            $s .= '</div></td>';
        }
        
        
        
        
    }
    $s .= ' </tr>';
    return $s;
}

function form_create($d, $data) {
    $s = 'form_' . $d[2];
    $r = $s($d, $data);
    return $r;
}

//hidden
function form_hidden($d, $data) {
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    return "<input type='hidden' name='{$d[0]}'  value='{$value}'  />";
}

//text
function form_text($d, $data) {
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $h = '';
    if(isset($d[5])){
         $h = '<div class=" desction col-md-2 small">'.$d[5].'</div>';
    }
    $s = '<div class="form-group   ' . $class . '  form_' . $d[0] . '">
                    <label class="col-md-3 control-label" for="example-hf-email">' . $d[1] . '</label>
                    <div class="col-md-5">
                      <input class="form-control" ' . $class . ' type="text"  data-name="' . $d[0] . '"  name="' . $d[0] . '"  value="' . $value . '"  >
                    </div>
                    ' . $h . '
                  </div>';

    return $s;
}

//text
function form_areatext($d, $data) {
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $h = '';
    $s = '<div class="form-group ' . $class . ' form_' . $d[0] . '">
                    <label class="col-md-3 control-label" for="example-hf-email">' . $d[1] . '</label>
                    <div class="col-md-5">
                     <textarea class="form-control "  name="' . $d[0] . '" rows="6" placeholder="内容..">' . $value . '</textarea>
                     
                    </div>
                    ' . $h . '
                  </div>';



    return $s;
}

//password
function form_password($d, $data) {
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';

    $h = '';
    $s = '<div class="form-group ' . $class . '  form_' . $d[1] . '">
                    <label class="col-md-3 control-label" for="example-hf-email">' . $d[1] . '</label>
                    <div class="col-md-5">
                      <input class="form-control" type="password"  data-name="' . $d[0] . '"  name="' . $d[0] . '"  value=""  >
                    </div>
                    ' . $h . '
                  </div>';


    return $s;
}

//单选
function form_radio($d, $data) {
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : 0;
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $rowlist = isset($d[5]) ? $d[5] : [0 => '启用', 1 => '停用'];


    $h = '';
    $s = ' <div class="layui-form-item ' . $class . '  form_' . $d[0] . '">
                    <label class="col-md-3 control-label">' . $d[1] . '</label>
                    <div class="col-md-5">';
    if ($rowlist) {
        foreach ($rowlist as $k => $v) {
            $checked = "value='{$k}'";
            $s .= '<label class="lyear-radio radio-inline radio-primary">
                        <input type="radio" data-name="' . $d[0] . '"   name="' . $d[0] . '" ' . $checked . ' value="' . $k . '"><span>' . $v . '</span>
                      </label>';
        }
    }
    $s .= '</div>' . $h . '</div>';

    return $s;
}

//单选
function form_select($d, $data) {
  
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : 0;
    }
    //aa($value);
    $tishi = isset($d[6]) ? $d[6] : '';
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $rowlist = isset($d[5]) ? $d[5] : [0 => '启用', 1 => '停用'];


    $h = '';
    $s = ' <div class="form-group col-md-12 ' . $class . ' form_' . $d[0] . '">
                    <label class="col-md-3 control-label">' . $d[1] . '</label>
                    <div class="col-md-5">  <select class="form-control" id="' . $d[0] . '" name="' . $d[0] . '" size="1">';
    if ($rowlist) {
      
        foreach ($rowlist as $k => $v) {
          
            $checked = (isset($value) && ($k == $value)) ? 'selected="selected"' : '';
            $s .= '<option  ' . $checked . ' value="' . $k . '">' . $v . '</option>';
        }
    }
    $s .= '</select></div>' . $h . '</div>';



    return $s;
}

//单选群分类
function form_select_group($d, $data) {

    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : 0;
    }
    $tishi = isset($d[6]) ? $d[6] : '';
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $rowlist = isset($d[5]) ? $d[5] : [0 => '启用', 1 => '停用'];

    $h = '';
    $s = ' <div class="form-group  col-md-12' . $class . ' form_' . $d[0] . '">
                    <label class="col-md-3 control-label">' . $d[1] . '</label>
                    <div class="col-md-5">  <select class="form-control" id="' . $d[0] . '" name="' . $d[0] . '" size="1"><option  value="0">顶级</option>';
    if ($rowlist) {
        
        foreach ($rowlist as $k => $v) {
            $strr = '';
            $checked = (isset($data['id'])) && ($v['id'] ==$data['id']) ? 'selected="selected"' : '';
            $s .= '<option  ' . $checked . ' value="' . $v['id'] . '">' . $strr . $v['title'] . '</option>';
            if (!empty($v['data'])) {
                $strr = '--';
                foreach ($v['data'] as $k1 => $v1) {
                    $checked = (isset($data['id'])) && ($v1['id'] == $data['id']) ? 'selected="selected"' : '';
                    $s .= '<option  ' . $checked . ' value="' . $v1['id'] . '">' . $strr . $v1['title'] . '</option>';
                    if (!empty($v1['data'])) {
                         $strr = '----';
                        foreach ($v1['data'] as $k2 => $v2) {
                            $checked = (isset($data['id'])) && ($v2['id'] == $data['id']) ? 'selected="selected"' : '';
                            $s .= '<option  ' . $checked . ' value="' . $v2['id'] . '">' . $strr . $v2['title'] . '</option>';

                        }
                    }
                }
            } 
        }
    }
    $s .= '</select></div>' . $h . '</div>';








//未改
    /* $value = '';
      if (isset($data[$d[0]])) {
      $value = $data[$d[0]];
      } else {
      $value = isset($d[3]) ? $d[3] : 0;
      }
      $class = isset($d[4]) ? $d[4] : 'col-md-12';
      $rowlist = isset($d[5]) ? $d[5] : [0 => '启用', 1 => '停用'];
      $s = "<div class='layui-form-item'>
      <label class='layui-form-label'><span class='c-red'>*</span>{$d[1]}：</label>
      <div class='layui-input-inline'> <select lay-filter='{$d[0]}' class='' size='1' name='{$d[0]}'><option value='0'>" . lang('form_select_0_cate') . "</option>";
      foreach ($rowlist as $k => $v) {
      $checked = "";
      if ($v['id'] == $value) {
      $checked = " selected ";
      }

      $s .= "<option value='{$v['id']}' {$checked}>{$v['title']}</option>";
      if (!empty($v['data'])) {
      foreach ($v['data'] as $key => $val) {
      $checked1 = '';
      if ($val['id'] == $value) {
      $checked1 = " selected ";
      }
      $s .= "<option value='{$val['id']}' {$checked1}>" . prant_biao(1) . "{$val['title']}</option>";
      }
      }
      }
      $s .= "</select></div></div>"; */

    return $s;
}

function form_select_group_Data($v, $s = '', $value = '') {

    foreach ($v as $key => $val) {
        if ($val['id'] == $value) {
            $checked = " selected ";
        }
        $s .= "<option value='{$val['id']}' {$checked}>{$val['title']}</option>";
    }
    return $s;
}

//单图
function form_img($d, $data) {

    $value = '';
    $zhen = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $zhen = $value;
    $value = empty($value) ? '/style/admin/images/linshi/noimage.png' : $value;
    $class = isset($d[4]) ? $d[4] : 'col-md-12';



    $s = '<div class="form-group ' . $class . ' col-md-12 >
                            <label for="type">' . $d[1] . '</label>
                            <div class="form-controls ">
                                <div class="col-md-3">
                                    <img class="uploads-img imgshow' . $d[0] . '"  src="' . $value . '"   />
                                    <button class="btn btn-success btn-w-md addimg" onclick="upimg(this)"  data-i="' . $d[0] . '" type="button">添加图片</button>
                                    <input style="display:none;" onchange="uploade(this)" data-i="' . $d[0] . '" type="file" class="upimg_' . $d[0] . '" >
                                         <input name="' . $d[0] . '" value="' . $zhen . '"  data-i="' . $d[0] . '" type="hidden" class="upimga_' . $d[0] . '" >
                                </div>

                            </div>
                        </div>';
    return $s;
}

//多图
function form_imgs($d, $data) {

    $value = '';
    $zhen = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
        $value = $value;
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $moren = '/style/admin/img/noimage.png';

    $zhen = $value;
    $value = empty($value) ? [] : explode(PHP_EOL, $value);
    $class = isset($d[4]) ? $d[4] : 'col-md-12';

    $s = ' <div class="form-group ' . $class . ' col-md-12">
                            <label for="type">' . $d[1] . '</label>
                            <div class="form-controls ">
                                <div class="col-md-12 lyear-uploads-pic" class="upimgsshow_' . $d[0] . '">';
    foreach ($value as $v) {
        $s . '<figure>
                                        <img class="uploads-imgs "  src="' . $v . '"  />
                                        <figcaption  >
                                            <a onclick="delimg(this)" class="btn btn-round btn-square btn-danger" ><i class="mdi mdi-delete"></i></a>
                                        </figcaption>
                                    </figure>';
    }


    $s .= '</div>
                                <button class="btn btn-success btn-w-md "  onclick="upimg(this)"  data-i="' . $d[0] . '"  type="button">添加图片</button>
                                <input style="display:none;" multiple onchange="uploade1(this)" data-i="' . $d[0] . '" type="file" class="upimgs_' . $d[0] . '" >
                                    <input   type="hidden" name="' . $d[0] . '"  value="' . $zhen . '" class="upimgsa_' . $d[0] . '" >

                            </div>
                        </div>';
    return $s;
}

//多选
function form_checkbox($d, $data) {
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $rowlist = isset($d[5]) ? $d[5] : [0 => '启用', 1 => '停用'];


    $value = explode(",", $value);



    $s = ' <div class="form-group ' . $class . '  form_' . $d[0] . '">
                    <label class="col-md-3 control-label">' . $d[1] . '</label>
                    <div class="col-md-5">';
    if ($rowlist) {
        foreach ($rowlist as $k => $v) {
            $checked = in_array($k, $value) ? 'checked=""' : '';
            $s .= ' <label class="lyear-checkbox checkbox-inline checkbox-primary">
                    <input type="checkbox"   name="' . $d[0] . '[]" ' . $checked . ' value="' . $k . '"><span>' . $v . '</span>
                  </label>';
        }
    }
    $s .= '</div></div>';




    return $s;
}

function form_content($d, $data) {
    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $h = '';
    $s = '<div class="form-group ' . $class . ' form_' . $d[0] . '">
                    <label class="col-md-3 control-label" for="example-hf-email">' . $d[1] . '</label>
                    <div class="col-md-5">
                     <textarea id="editor" class="form-contro22l "  name="' . $d[0] . '" rows="6" placeholder="内容..">' . $value . '</textarea>
                     
                    </div>
                    ' . $h . '
                  </div>';

    return $s;
}

//数字
function form_number($d, $data) {

    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : 0;
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';
    $word = isset($d[5]) ? $d[5] : '';


    $h = '';
    $s = '<div class="form-group  ' . $class . '  form_' . $d[0] . '">
                    <label class="col-md-3 control-label" for="example-hf-email">' . $d[1] . '</label>
                    <div class="col-md-5">
                      <input class="form-control" ' . $class . ' type="number"  data-name="' . $d[0] . '"  name="' . $d[0] . '"  value="' . $value . '"  >
                    </div>
                    ' . $h . '
                  </div>';



    return $s;
}

//时间
function form_date($d, $data) {

    $value = '';
    if (isset($data[$d[0]])) {
        $value = $data[$d[0]];
    } else {
        $value = isset($d[3]) ? $d[3] : '';
    }
    $class = isset($d[4]) ? $d[4] : 'col-md-12';




    $h = '';
    $s = '<div class="form-group  ' . $class . '  form_' . $d[0] . '">
                    <label class="col-md-3 control-label" for="example-hf-email">' . $d[1] . '</label>
                    <div class="col-md-5">
                     <input class="form-control js-datepicker m-b-10" type="text" id="example-datepicker" name="' . $d[0] . '" placeholder="yyyy-mm-dd"  value="' . $value . '" data-date-format="yyyy-mm-dd" />
                    </div>
                    ' . $h . '
                  </div>';

    return $s;
}

function array_kv($d, $key = 'id', $val = 'name',$s=0) {
    $data = [];
    foreach ($d as $v) {
        if($s==0){
             $data[$v[$key]] = $v[$val];
        }else{
             $data[$v[$key]] = $v;
        }
       
    }
    return $data;
}

function array_useclomn($data = [], $d = []) {
    $a = [];
    foreach ($d as $v) {
        $a[$v] = $data[$v];
    }
    return $a;
}

/*
 * 2022-09-14
 * 自定义公共form 表单 ， 返回字符串
 * xiaoxiao
 * type:0：字符串 1：数字 2：单选，3开关，4多选,5.select 选择，6.json 数组
 */

function show_form_item($data) {
    if (is_object($data)) {
        $data = get_object_vars($data);
    }
    $adclss = ' form-addclass';
    $s = '';
    $h = '<div class="col-md-3 small xiala">'.$data['desction'].'</div>';
    //字符串
    if ($data['types'] == 0) {
        $s = '<div class="form-group form_' . $data['name'] . '">
                    <label class="col-md-2 control-label" for="example-hf-email">' . $data['title'] . '</label>
                    <div class="col-md-3">
                      <input class="form-control" type="text"  data-name="' . $data['name'] . '"  name="' . $data['name'] . '"  value="' . $data['value'] . '"  >
                    </div>
                    ' . $h . '
                  </div>';
    } elseif ($data['types'] == 1) {
        //数字

        $s = '<div class="form-group form_' . $data['name'] . '">
                    <label class="col-md-2 control-label" for="example-hf-email">' . $data['title'] . '</label>
                    <div class="col-md-3">
                      <input class="form-control" type="number"   name="' . $data['name'] . '"  value="' . $data['value'] . '"  >
                    </div>
                    ' . $h . '
                  </div>';
    } elseif ($data['types'] == 2) {
        //单选
        $formdata = explode("\n", $data['content']);

        $s = ' <div class="layui-form-item  form_' . $data['name'] . '">
                    <label class="col-md-2 control-label">' . $data['title'] . '</label>
                    <div class="col-md-3">';
        if ($formdata) {
            foreach ($formdata as $k => $v) {
                $checked = $k == $data['value'] ? 'checked' : '';
                $s .= '<label class="lyear-radio radio-inline radio-primary">
                        <input type="radio" data-name="' . $data['name'] . '"   name="' . $data['name'] . '" ' . $checked . ' value="' . $k . '"><span>' . $v . '</span>
                      </label>';
            }
        }
        $s .= '</div>' . $h . '</div>';
    } elseif ($data['types'] == 3) {
        //开关
        $checked = 1 == $data['value']||'on'== $data['value'] ? 'checked=""' : '';


        $s = '<div class="form-group form_' . $data['name'] . '">
                       <label class="col-md-2 control-label">' . $data['title'] . '</label>
                         <div class="col-xs-3"><label class="lyear-switch switch-outline switch-success">
                            <input type="checkbox" ' . $checked . ' name="' . $data['name'] . '"  data-name="' . $data['name'] . '" >
                        <span></span>
                      </label></div> ' . $h . '</div>';
    } elseif ($data['types'] == 4) {
        $valuarr= explode(',', $data['value']);
        //多选
        $formdata = explode("\n", $data['content']);

        $s = ' <div class="form-group  form_' . $data['name'] . '">
                    <label class="col-md-2 control-label">' . $data['title'] . '</label>
                    <div class="col-md-3">';
        if ($formdata) {
            foreach ($formdata as $k => $v) {
                $checked = in_array($k, $valuarr) ? 'checked' : '';
                $s .= ' <label class="lyear-checkbox checkbox-inline checkbox-primary">
                    <input type="checkbox"   name="' . $data['name'] . '" ' . $checked . ' value="' . $k . '"><span>' . $v . '</span>
                  </label>';
            }
        }
        $s .= '</div>' . $h . '</div>';
    } elseif ($data['types'] == 5) {
        //多选1  下拉
        $formdata = explode("\n", $data['content']);

        $s = ' <div class="form-group form_' . $data['name'] . '">
                    <label class="col-md-2 control-label">' . $data['title'] . '</label>
                    <div class="col-md-3">  <select class="form-control" id="' . $data['name'] . '" name="' . $data['name'] . '" size="1">';
        if ($formdata) {
            foreach ($formdata as $k => $v) {
                $checked = $k == $data['value'] ? 'selected="selected"' : '';
                $s .= '<option  ' . $checked . ' value="' . $k . '">' . $v . '</option>';
            }
        }
        $s .= '</select></div>' . $h . '</div>';
    } elseif ($data['types'] == 6) {
        //textarea 多行内容


        $s = '<div class="form-group form_' . $data['name'] . '">
                    <label class="col-md-2 control-label" for="example-hf-email">' . $data['title'] . '</label>
                    <div class="col-md-3">
                     <textarea class="form-control" id="' . $data['name'] . '" name="' . $data['name'] . '" rows="6" placeholder="内容..">'.$data['value'].'</textarea>
                     
                    </div>
                    ' . $h . '
                  </div>';
    } elseif ($data['types'] == 7) {
        $img= empty($data['value'])?'/style/admin/images/linshi/noimage.png':$data['value'];
        //单图
        $s = '<div class="form-group form_' . $data['name'] . '">
                    <label class="col-md-2 control-label" for="example-hf-email">' . $data['title'] . '</label>
                    <div class="col-md-3">
                    <input type="hidden" class="input_' . $data['name'] . '" name="' . $data['name'] . '" value="'.$data['value'].'" />
                      <img  onerror="this.onerror=null;this.src=`/style/admin/images/linshi/noimage.png`;" class="layui-upload-img uploadimg show_' . $data['name'] . '" data-name="' . $data['name'] . '" style=" width: 50%; height: auto; min-height:50px; border:1px solid #ddd; " src="' . $img . '" />
                     
                    </div>
                    ' . $h . '
                  </div>';
    } elseif ($data['types'] == 8) {
        //多图
        $formdata = explode("\n", $data['content']);

        $s = '<div class="form-group form_' . $data['name'] . '">
                    <label class="col-md-2 control-label" for="example-hf-email">' . $data['title'] . '</label>
                    <div class="col-md-3">';
        foreach ($formdata as $k => $v) {
            $s .= ' <img class="layui-upload-img" style=" width: auto; height: 100px;" src="' . $v . '" />';
        }
        $s .= '</div>
                    ' . $h . '
                  </div>';
    }
    return $s;
}

if (!function_exists('settings')) {

    /**
     * 绑定一个类到容器
     * @param string|array $abstract 类标识、接口（支持批量绑定）
     * @param mixed        $concrete 要绑定的类、闭包或者实例
     * @return Container
     */
    function settings($name = '') {
        $m = new Settings;
        return $m->where('name', $name)->value('value');
    }

}

function get_ip() {
    $ip = false;
    if (!empty($_SERVER["HTTP_CLIENT_IP"])) {
        $ip = $_SERVER["HTTP_CLIENT_IP"];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(", ", $_SERVER['HTTP_X_FORWARDED_FOR']);
        if ($ip) {
            array_unshift($ips, $ip);
            $ip = FALSE;
        }
        for ($i = 0; $i < count($ips); $i++) {
            if (!eregi("^(10│172.16│192.168).", $ips[$i])) {
                $ip = $ips[$i];
                break;
            }
        }
    }
    return ($ip ? $ip : $_SERVER['REMOTE_ADDR']);
}

//删除目录下所有文件
function deleteDir($path) {
    if (is_dir($path)) {
        //扫描一个文件夹内的所有文件夹和文件并返回数组
        $p = scandir($path);
        foreach ($p as $val) {
            //排除目录中的.和..
            if ($val != "." && $val != "..") {
                //如果是目录则递归子目录，继续操作
                if (is_dir($path . '/' . $val)) {
                    //子目录中操作删除文件夹和文件
                    deleteDir($path . '/' . $val);
                    //目录清空后删除空文件夹
                    @rmdir($path . '/' . $val);
                } else {
                    //如果是文件直接删除
                    unlink($path . '/' . $val);
                }
            }
        }
    }
    @rmdir($path);
}

function table_form($data = [], $d = []) {
    //field, 名称，类型,狂描述，
    $s = '<form class="pull-right search-bar" method="get" action="" role="form">';
    foreach ($data as $k => $v) {
        $type = $v[2];
      
        $pl = isset($v[3]) ? $v[3] : '';

        if ($type == 'text') {
            $value = isset($d[$v[0]]) ? $d[$v[0]] : '';
            $s .= '<div class="form-group form-group-ml10 fl">
                            <label class="sr-only" >' . $v[1] . '</label>
                            <input class="form-control ' . $v[0] . '" type="text"  value="' . $value . '"  name="' . $v[0] . '" placeholder="' . $pl . '">
                        </div>';
        } elseif ($type == 'select') {
            $value = isset($d[$v[0]]) ? $d[$v[0]] : '';
            $list = isset($v[4]) && !empty($v[4]) ? $v[4] : [0 => '开启', 1 => '关闭'];
       

            $s .= '<div class="form-group form-group-ml10 fl" style="width:150px;">
                   <span class="fl" style="float:left; margin-top:5px; width:60px;"  >' . $v[1] . '</span>
                       <div style="width:80px; float:left;">
                    <select class="form-control "  name="' . $v[0] . '"  size="1">';


            $s .= '<option value="">ALL</option>';
            foreach ($list as $kk => $vv) {
                $check = is_numeric($value) && $value == $kk ? ' selected="" ' : '';
                $s .= '<option ' . $check . '  value="' . $kk . '">' . $vv . '</option>';
            }
            $s .= ' </select></div> </div>';
        } elseif ($type == 'date2') {
            $strttime = isset($d['starttime']) ? $d['starttime'] : '';
            $endtime = isset($d['endtime']) ? $d['endtime'] : '';


            $s .= '<div class="form-group form-group-ml10 fl">
                     <div class="input-daterange input-group js-datepicker" data-auto-close="false" data-date-format="yyyy-mm-dd">
                  <input class="form-control"   value="' . $strttime . '"  type="text" id="example-daterange1" name="starttime" placeholder="起始时间">
                  <span class="input-group-addon"><i class="mdi mdi-chevron-right"></i></span>
                  <input class="form-control" type="text"  value="' . $endtime . '" id="example-daterange2" name="endtime" placeholder="结束时间">
                </div>
                        </div>';
        }
    }
    $s .= ' <div class="form-group form-group-ml10 fl"><input value="查询" type="submit" class="btn btn-primary ajax-post" /> </div>  </form>';
    return $s;
}

function shichang($a) {
    if ($a > 60) {
        $h = floor($a / 60) . "小时";
        $t = $a - floor($a / 60) * 60;
        if ($t > 0) {
            $h .= $t . "分钟";
        }
        return $h;
    } else {
        return $a . "分钟";
    }
}
function getAllFiles($dir, $excludeDirs = ['vendor', 'runtime']) {
    $files = [];

    $iterator = new RecursiveIteratorIterator(
            new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS), function ($file, $key, $iterator) use ($excludeDirs) {
        // 排除目录
        if ($iterator->hasChildren()) {
            return !in_array($file->getFilename(), $excludeDirs);
        }
        return true;
    }
            ), RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($iterator as $fileInfo) {
        if ($fileInfo->isFile()) {
            $files[] = $fileInfo->getPathname();
        }
    }

    return $files;
}