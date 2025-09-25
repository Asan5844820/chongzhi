<?php
use Workerman\Worker;

require_once __DIR__.'/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';

$worker = new Worker("tcp://{$config['host']}:{$config['port']}");
$worker->count = $config['worker_count'];

$worker->onMessage = function($connection, $data) {
    $connection->send('Hello from Workerman');
};

Worker::runAll();
