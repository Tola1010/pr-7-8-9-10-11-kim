<?php
namespace App\Model;
final class Product { public function __construct(private int $id,private string $name,private int $price){if($id<1||$price<0||trim($name)==='')throw new \InvalidArgumentException('Некорректный товар.');}public function id():int{return $this->id;}public function name():string{return $this->name;}public function price():int{return $this->price;} }
