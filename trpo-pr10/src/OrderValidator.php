<?php
final class OrderValidator {
 public function __construct(private array $deliveries) {}
 public function validate(array $input): array {
  $v=[];$e=[];foreach(['name','email','phone','address','delivery'] as $k)$v[$k]=isset($input[$k])&&is_string($input[$k])?trim($input[$k]):'';
  if($v['name']==='')$e['name']='Введите имя.';
  $emailValid=(bool)filter_var($v['email'],FILTER_VALIDATE_EMAIL);
  if(!$emailValid)$e['email']='Введите корректный email.';
  if(!$emailValid&&$v['phone']==='')$e['phone']='Укажите телефон, если email некорректен.';
  if(!isset($this->deliveries[$v['delivery']]))$e['delivery']='Выберите способ доставки.';
  if(($v['delivery']==='courier')&&$v['address']==='')$e['address']='Для курьера укажите адрес.';
  return ['values'=>$v,'errors'=>$e];
 }
}
