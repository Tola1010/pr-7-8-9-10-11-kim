<?php
declare(strict_types=1);
final class CartService {
 private const KEY='training_cart';
 public function __construct(){if(!isset($_SESSION[self::KEY])||!is_array($_SESSION[self::KEY]))$_SESSION[self::KEY]=[];}
 public function add(int $id):void{if($id<1)return;$c=$this->getItems();$c[$id]=($c[$id]??0)+1;$_SESSION[self::KEY]=$c;}
 public function remove(int $id):void{$c=$this->getItems();unset($c[$id]);$_SESSION[self::KEY]=$c;}
 public function setQuantity(int $id,int $qty):void{$c=$this->getItems();if($qty<=0)unset($c[$id]);else $c[$id]=min($qty,99);$_SESSION[self::KEY]=$c;}
 public function getItems():array{return $_SESSION[self::KEY]??[];}
 public function clear():void{$_SESSION[self::KEY]=[];}
 public function total(array $products):int{$sum=0;foreach($this->getItems() as $id=>$qty)if(isset($products[$id]))$sum+=$products[$id]['price']*$qty;return $sum;}
}
