<?php

return [
    'APP_DEBUG'>TRUE,
    'URL_HTML_SUFFIX'=>'html',
    'exception_tmpl' => app()->getRootPath() . 'view/admin/public/think_exception.tpl',
    'dispatch_success_tmpl' => app()->getRootPath() . 'view/admin/public/success.html',
    'dispatch_error_tmpl' => app()->getRootPath() . 'view/admin/public/success.html',
];
