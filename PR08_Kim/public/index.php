<?php
declare(strict_types=1);
require_once __DIR__.'/../src/CatalogController.php';
try{$repo=new CatalogRepository(__DIR__.'/../data');(new CatalogController($repo))->index();}
catch(Throwable $e){http_response_code(500);echo '<h1>Ошибка приложения</h1><p>'.htmlspecialchars($e->getMessage(),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8').'</p>';}
