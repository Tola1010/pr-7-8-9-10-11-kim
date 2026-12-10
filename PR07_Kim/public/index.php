<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Router.php';
require_once __DIR__.'/../src/Controllers.php';
$router=new Router(__DIR__.'/../data/routes.csv');
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$router->dispatch($_SERVER['REQUEST_METHOD']??'GET',rtrim($path,'/')?:'/');
