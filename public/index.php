<?php

/**
 * Laravel Front Controller
 *
 * This file is the entry point for all requests in local/dev when using
 * the built-in PHP server (`php artisan serve`) or a web server that points
 * the document root to the `public/` directory.
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

/** @var \Illuminate\Foundation\Http\Kernel $kernel */
$kernel = $app->make(Kernel::class);

$request = Request::capture();
$response = $kernel->handle($request);

$response->send();

$kernel->terminate($request, $response);


