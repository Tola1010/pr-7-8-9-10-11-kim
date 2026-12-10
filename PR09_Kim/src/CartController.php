<?php
declare(strict_types=1);
require_once __DIR__.'/CartService.php';require_once __DIR__.'/helpers.php';
final class CartController {
 private array $products=[];private CartService $cart;
 public function __construct(){$rows=json_decode((string)file_get_contents(__DIR__.'/../data/products.json'),true,512,JSON_THROW_ON_ERROR);foreach($rows as $r)$this->products[(int)$r['id']]=$r;$this->cart=new CartService();}
 public function catalog():void{$products=array_values($this->products);$cartItems=$this->cart->getItems();require __DIR__.'/../views/catalog.php';}
 public function showCart():void{$cartItems=$this->cart->getItems();$productsById=$this->products;$total=$this->cart->total($productsById);require __DIR__.'/../views/cart.php';}
 public function handle(string $action):void{
  $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);
  if($action==='add'&&$id&&isset($this->products[$id]))$this->cart->add($id);
  elseif($action==='remove'&&$id)$this->cart->remove($id);
  elseif($action==='update'&&$id&&isset($this->products[$id])){$q=filter_input(INPUT_POST,'quantity',FILTER_VALIDATE_INT);if($q!==false&&$q!==null)$this->cart->setQuantity($id,$q);}
  elseif($action==='clear')$this->cart->clear();
  else{http_response_code(400);echo 'Некорректное действие.';return;}
  header('Location: '.($action==='add'? '/?added=1':'/cart'),true,303);exit;
 }
}
