<?php

declare(strict_types=1);

use App\Core\Env;
use App\Core\Session;

require dirname(__DIR__) . '/vendor/autoload.php';

Env::load(dirname(__DIR__) . '/.env');

/** @var array{name:string,env:string,debug:bool,url:string,session_name:string} $config */
$config = require dirname(__DIR__) . '/config/app.php';

Session::start($config['session_name']);

$router = require dirname(__DIR__) . '/routes/web.php';
$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/'
);
