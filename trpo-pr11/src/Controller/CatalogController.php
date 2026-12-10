<?php
namespace App\Controller;
use App\Repository\ProductRepository;
final class CatalogController { public function __construct(private ProductRepository $products){} public function index():array{return ['view'=>'Каталог','data'=>['products'=>$this->products->all()]];} }
