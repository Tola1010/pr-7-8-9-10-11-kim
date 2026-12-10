<?php
declare(strict_types=1);
require_once __DIR__.'/CatalogRepository.php';require_once __DIR__.'/helpers.php';
final class CatalogController {
 public function __construct(private CatalogRepository $repo){}
 public function index():void{
  $raw=filter_input(INPUT_GET,'category',FILTER_VALIDATE_INT);
  $categoryId=($raw!==false&&$raw!==null&&$raw>0)?$raw:null;
  $sort=(string)($_GET['sort']??'name');if(!in_array($sort,['name','price','stock'],true))$sort='name';
  $categories=$this->repo->getCategories();$products=$this->repo->getProducts($categoryId,$sort);
  $selectedCategory=$categoryId?$this->repo->findCategory($categoryId):null;
  require __DIR__.'/../views/catalog.php';
 }
}
