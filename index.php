<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../src/CartController.php';
$c=new CartController();$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){$c->handle((string)($_POST['action']??''));}
elseif($path==='/cart')$c->showCart();
elseif($path==='/')$c->catalog();
else{http_response_code(404);require __DIR__.'/../views/404.php';}
