<?php


$connect = mysqli_connect('127.0.0.1','root','root', 'jilu', '3306');

function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } else {
        return $_SERVER['REMOTE_ADDR'] ?$_SERVER['REMOTE_ADDR'] :'未知';
    }
}

function getRequestUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
                 || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    return $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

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
      
        exit;
    }
}


$aa = [
    'ip' => isset($_GET['d'])?$_GET['d']:'',
    'url' => isset($_GET['c'])?$_GET['c']:'',
    'www'=>isset($_GET['c'])?$_GET['c']:'',
    'addtime'=>date('Y-m-d H:i:s'),
    'content'=> json_encode($_GET,JSON_UNESCAPED_UNICODE)
];

db_add('jilu', $aa);
print_r(3);
exit;
return true;









