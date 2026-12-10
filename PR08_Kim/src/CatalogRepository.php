<?php
declare(strict_types=1);
require_once __DIR__.'/Models.php';
final class CatalogRepository {
 private array $categories=[];private array $products=[];
 public function __construct(string $dir){
  $cats=json_decode((string)file_get_contents($dir.'/categories.json'),true,512,JSON_THROW_ON_ERROR);
  $rows=json_decode((string)file_get_contents($dir.'/products.json'),true,512,JSON_THROW_ON_ERROR);
  foreach($cats as $row){$c=Category::fromArray($row);$this->categories[$c->id]=$c;}
  foreach($rows as $row){$name=$this->categories[(int)$row['category_id']]->name??'Без категории';$this->products[]=Product::fromArray($row,$name);}
 }
 public function getCategories():array{return array_values($this->categories);}
 public function findCategory(int $id):?Category{return $this->categories[$id]??null;}
 public function getProducts(?int $categoryId=null,string $sort='name'):array{
  $items=$this->products;
  if($categoryId!==null)$items=array_values(array_filter($items,fn($p)=>$p->categoryId===$categoryId));
  $comparators=['name'=>fn($a,$b)=>strnatcasecmp($a->name,$b->name),'price'=>fn($a,$b)=>$a->price<=>$b->price,'stock'=>fn($a,$b)=>$b->stock<=>$a->stock];
  usort($items,$comparators[$sort]??$comparators['name']);return $items;
 }
}
