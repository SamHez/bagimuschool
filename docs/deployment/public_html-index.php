<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// For /home/ACCOUNT/bagimuschool and /home/ACCOUNT/public_html.
$base = dirname(__DIR__).'/bagimuschool';

if (file_exists($maintenance = $base.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';
$app = require_once $base.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);
$app->handleRequest(Request::capture());
