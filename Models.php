<?php
declare(strict_types=1);
final class Category {
 public function __construct(public int $id,public string $name){}
 public static function fromArray(array $a):self{return new self((int)$a['id'],(string)$a['name']);}
}
final class Product {
 public function __construct(public int $id,public string $name,public int $price,public int $categoryId,public int $stock,public string $categoryName='Без категории'){}
 public static function fromArray(array $a,string $categoryName):self{return new self((int)$a['id'],(string)$a['name'],(int)$a['price'],(int)$a['category_id'],(int)$a['stock'],$categoryName);}
}
