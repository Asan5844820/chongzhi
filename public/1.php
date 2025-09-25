<?php

function env($str = '', $a = '') {
    return $a;
}

function aa($a) {
    print_r($a);
    exit;
}

$db = require '../config/database.php';
$connect = mysqli_connect($db['connections']['mysql']['hostname'], $db['connections']['mysql']['username'], $db['connections']['mysql']['password'], $db['connections']['mysql']['database'], '3306');

function db_all($sql = '') {
    global $connect;
    $query = mysqli_query($connect, $sql);
    $a = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $a[] = $row;
    }
    return $a;
}

function db_one($sql = '') {
    global $connect;
    $query = mysqli_query($connect, $sql);
    if (!$query) {
        return [];
    }
    $row = mysqli_fetch_assoc($query);
    return $row ? $row : [];
}

function db_add($table, $arr) {
    global $connect;
    $sql = "insert into {$table} (" . implode(',', array_keys($arr)) . ") values ('" . implode("','", array_values($arr)) . "')";

    $query = mysqli_query($connect, $sql);
    $id = mysqli_insert_id($connect);
    if ($id > 0) {
        return $id;
    } else {
        echo "insert {$table} error";
        print_r($arr);
        exit;
    }
}

/* $url="https://www.waitang.com/list/60.html#google_vignette";
  $ret= file_get_contents($url);
  $p='/<li class="link "><a href="(.*?)">(.*?)<\/a><\/li><li class="line"><\/li>/ism';
  $cid=17;
  preg_match_all($p, $ret,$m);
  if(isset($m[1])){
  foreach($m[1] as $k=> $v){
  $add=[
  'cid'=>$cid,
  'name'=>$m[2][$k],
  'addtime'=>date('Y-m-d H:i:s'),
  'code'=>1,
  'url'=>$v
  ];
  db_add('yt_cate',$add);

  }
  }
 */
//18-32
/* $id = 32;
  $url = "https://www.waitang.com";

  $sql = "select id,url from yt_cate where id={$id} ";
  $d = db_one($sql);

  if ($d) {
  $u = "https://www.waitang.com/".$d['url'];
  $ret = file_get_contents($u);
  $p='/<li>.*?<a href="(.*?)" title="(.*?)"><img /ism';
  $p = '/<li>\s*<a\s+href="([^"]+)"\s+title="([^"]+)">.*?<img\s+[^>]*src="([^"]+)"[^>]*>/is';


  preg_match_all($p, $ret,$m,PREG_SET_ORDER);
  if(isset($m[0])){
  foreach($m as $k=>$v){
  $arr=[
  'url'=>$v[1],
  'name'=>$v[2],
  'img'=>$v[3],
  'cid'=>$id,
  'addtime'=>date('Y-m-d H:i:s'),
  'did'=>1,
  "price"=>rand(80,120),
  'yprice'=>150,
  'sellnum'=>rand(10,50),
  'num'=>100,
  'moban'=>3
  ];

  db_add("yt_goods", $arr);


  }
  }
  print_r(333);
  exit;


  }

 */
/*
do_job();
function do_job() {
    global $connect;
    $url = "https://www.waitang.com";

    $sql = "select id,img,url from yt_goods where id>30 and isd=0 order by id asc ";
    $d = db_one($sql);

    if (!$d) {
        echo "没找到数据1" . PHP_EOL;
        return false;
    }
    $id = $d['id'];
     $sql = "update yt_goods set isd=2  where id={$id}";
        mysqli_query($connect, $sql);
    $u = $url . $d["url"];
    $ret = file_get_contents($u);
    if ($ret) {
        $add = [
            'user' => '张三',
            'num' => '1'
        ];
        $p = '/<li><span>课程主讲：<\/span>(.*?)<\/li>/ism';
        preg_match($p, $ret, $m);
        if (isset($m[1])) {
            $add['user'] = $m[1];
        }
        $p = '/<li><span>视频数量：<\/span>(.*?)<\/li>/ism';
        preg_match($p, $ret, $m);
        if (isset($m[1])) {
            $add['num'] = $m[1];
        }
        $p = '/<li><span>课程时长：<\/span>(.*?)<\/li>/ism';
        preg_match($p, $ret, $m);
        if (isset($m[1])) {
            $add['time'] = $m[1];
        }

        $p = '/<ul id="list0">(.*?)<\/ul>/ism';
        preg_match($p, $ret, $m);
        if (!isset($m[1])) {
            do_job();
            echo "没找到课程数据" . PHP_EOL;
            return false;
        }
        $p = '/<a\s+href="([^"]+)"[^>]*>(.*?)<\/a>/i';
        preg_match_all($p, $m[1], $m, PREG_SET_ORDER);
        if (empty($m)) {
            return FALSE;
        }
        $fahuo = [];
        foreach ($m as $v) {
            $nam = $v[2];
            $u1 = $url . $v[1];
            $add1 = [
                'name' => $nam,
            ];
            // /play/75982.html?75982-0-1
            $u1 = explode('?', $u1);
            if (!isset($u1[1])) {
                continue;
            }
            // https://www.waitang.com/mix/ajax/parse/id/75982-0-1
            $u2 = "https://www.waitang.com/mix/ajax/parse/id/" . $u1[1];
            $ret2 = file_get_contents($u2);
            $p = '/src="(.*?)"/ism';
            preg_match($p, $ret2, $m);
            if (isset($m[1])) {
                $add1['url'] = $m[1];
                $fahuo[] = $add1;
            }
        }


        $sql = "update yt_goods set content='" . json_encode($add,JSON_UNESCAPED_UNICODE) . "', fahuo='" . json_encode($fahuo,JSON_UNESCAPED_UNICODE) . "',isd=1  where id={$id}";

        $ret=mysqli_query($connect, $sql);
        echo "已执行一次：" . $id . PHP_EOL;
         do_job();
    }
}
 * 
 */
$sql="select id,img";

