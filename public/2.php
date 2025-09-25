<?php

$title = $_GET['f'] ? $_GET['f'] : 'index';
$stitle = strtolower($title);
$ftile = ucfirst($stitle);
$root = __DIR__;

function array_kv($a, $id = "id", $val = "name", $s = 0) {
    $d = [];
    foreach ($a as $k => $v) {
        if ($s == 0) {
            $d[$v[$id]] = $v[$val];
        } else {
            $d[$v[$id]] = $v;
        }
    }
    return $d;
}

function aa($a) {
    print_r($a);
    exit;
}

$dbhost = 'localhost';
$dbuser = 'root';
$dbpswd = 'root';
$dbname = 'yitian';


$db = new MySQLi($dbhost, $dbuser, $dbpswd, $dbname);

!mysqli_connect_error() or die("连接失败！！");

function db_one($sql = '') {
    global $db;
    $query = mysqli_query($db, $sql);
    if (!$query) {
        return [];
    }
    $row = mysqli_fetch_assoc($query);
    return $row ? $row : [];
}

function db_all($sql) {
    global $db;
    $data = [];
    $query = mysqli_query($db, $sql);
    if (!$query) {
        return [];
    }
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    return $data ? $data : [];
}

function db_add($table = '', $add = []) {
    global $db;
    $sql = "insert into {$table} (`" . implode("`,`", array_keys($add)) . "`) values ('" . implode("','", array_values($add)) . "')";
    $query = $db->query($sql);
    if (!$query) {
        echo $sql;
        exit;
    }
    $last_id = $db->insert_id;
    return $last_id;
}

function show_json($code = 0, $msg = '', $data = []) {
    echo json_encode([
        'code' => $code,
        'msg' => $msg,
        'data' => $data
    ]);
    exit;
}






//增加栏目
$catename = strtolower($ftile);
$sql = "select * from yt_admin_menu where  controller='{$catename}'";
$cc = db_one($sql);
if (!$cc) {
    $add = [
        "title" => "栏目" . $catename,
        'module' => 'admin',
        'controller' => $catename,
        'action' => '',
        'url' => "admin/{$catename}",
        'cid' => 0,
        'is_show' => 1,
        'desction' => '',
        'code' => 0,
        'bs' => $catename
    ];
    $id = db_add('yt_admin_menu',$add);
    $add['title'] = $catename . '列表';
    $add['action'] = 'index';
    $add['url'] = "admin/{$catename}/index";
    $add['cid'] = $id;
    $add['code'] = 1;
    $indexid = db_add('yt_admin_menu',$add);
    $add['title'] = '编辑';
    $add['action'] = 'edit';
     $add['url'] = "admin/{$catename}/edit";
    $add['cid'] = $indexid;
    $add['code'] = 2;
    db_add('yt_admin_menu',$add);
    $add['title'] = '修改';
    $add['action'] = 'update';
     $add['url'] = "admin/{$catename}/update";
    $add['cid'] = $indexid;
    $add['code'] = 2;
    db_add('yt_admin_menu',$add);
    $add['title'] = '删除';
    $add['action'] = 'del';
    $add['cid'] = $indexid;
     $add['url'] = "admin/{$catename}/del";
    $add['code'] = 2;
    db_add('yt_admin_menu',$add);
}
//修改管理员
$sql="select id from yt_admin_menu where id>0";
$list= db_all($sql);
$ids=[];
foreach($list as $v){
    $ids[]=$v['id'];
}
$sql="update yt_admin_role set mids='". implode(',', $ids)."' where id=1";
  $query = $db->query($sql);









$f = $root . './../app/admin/controller/*.php';
$a = glob($f);
$list = [];
foreach ($a as $k => $v) {
    $list[] = basename($v);
}
if (in_array($ftile . '.php', $list)) {
    echo "文件已经存在";
    exit;
}




$f = $root . './../app/admin/route/app.php';
$a = file_get_contents($f);

$s = PHP_EOL . PHP_EOL . '//' . $stitle . PHP_EOL . "Route::group('" . $stitle . "', function () {
    Route::rule('index', '" . $stitle . "/index');
    Route::rule('update', '" . $stitle . "/update');
    Route::rule('edit', '" . $stitle . "/edit');
     Route::rule('del', '" . $stitle . "/del');
});";

file_put_contents($f, $a . $s);









$f = $root . './../app/admin/controller/1.php';
$a = file_get_contents($f);
$a = str_replace('m66668888', $ftile, $a);
file_put_contents($root . './../app/admin/controller/' . $ftile . '.php', $a);


$f = $root . './../app/common/model/1.php';
$a = file_get_contents($f);
$a = str_replace('m66668888', $ftile, $a);
file_put_contents($root . './../app/common/model/' . $ftile . '.php', $a);
print_R("success");
exit;

