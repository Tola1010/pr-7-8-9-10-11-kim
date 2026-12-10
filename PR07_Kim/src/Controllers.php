<?php
declare(strict_types=1);
require_once __DIR__.'/helpers.php';
class HomeController {
 public function index():void {$config=json_decode(file_get_contents(__DIR__.'/../data/pages.json'),true)??[];require __DIR__.'/../views/home.php';}
 public function about():void {$config=json_decode(file_get_contents(__DIR__.'/../data/pages.json'),true)??[];require __DIR__.'/../views/about.php';}
}
class CatalogController {
 public function index():void {
  $config=json_decode(file_get_contents(__DIR__.'/../data/pages.json'),true)??[];
  $products=[['name'=>'Учебное пособие','description'=>'Материалы для самостоятельного изучения.'],['name'=>'Практический курс','description'=>'Пошаговые занятия и задания.'],['name'=>'Набор инструментов','description'=>'Полезные инструменты для обучения.']];
  require __DIR__.'/../views/catalog.php';
 }
}
