<?php
namespace App\Repository;
use App\Model\Product;
final class ProductRepository { public function __construct(private string $path){} public function all():array{$rows=json_decode((string)file_get_contents($this->path),true,512,JSON_THROW_ON_ERROR);return array_map(fn($r)=>new Product((int)$r['id'],(string)$r['name'],(int)$r['price']),$rows);}public function find(int $id):?Product{foreach($this->all() as $p)if($p->id()===$id)return $p;return null;} }
