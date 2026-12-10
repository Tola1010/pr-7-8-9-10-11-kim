<?php
declare(strict_types=1);
final class Router {
 private array $routes=[];
 public function __construct(string $file) {
  $h=fopen($file,'rb'); if(!$h) throw new RuntimeException('Не удалось открыть routes.csv');
  $headers=fgetcsv($h,0,';');
  while(($row=fgetcsv($h,0,';'))!==false) { if(count($row)<4) continue; $r=array_combine($headers,$row); $this->routes[$r['method'].' '.$r['path']]=$r; }
  fclose($h);
 }
 public function dispatch(string $method,string $path): void {
  $r=$this->routes[strtoupper($method).' '.$path]??null;
  if(!$r){http_response_code(404);require __DIR__.'/../views/404.php';return;}
  $class=$r['controller'];$action=$r['action'];
  if(!class_exists($class)||!method_exists($class,$action)){http_response_code(500);echo 'Ошибка маршрута.';return;}
  (new $class())->$action();
 }
}
