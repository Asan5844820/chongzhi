<?php

return [
    'URL_HTML_SUFFIX'=>'html',
    'middleware' => [
    app\admin\middleware\AdminAuth::class,
    ],
];
