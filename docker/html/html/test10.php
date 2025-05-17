<?php
class Person{
public $name;
public $age;

public function __construct($name,$age){
    $this->name=$name;
    $this->age=$age;
}

public function introduce(){
    echo "私の名前は" . $this->name . "です。年齢は" . $this->age . "歳です。";

      }
}

$person1=new Person("太郎",25);
$person2=new Person("花子",30);
echo $person1->name;//"太郎"と出力されます
echo $person2->age;//30と出力されます


$person1->introduce();//"私の名前は太郎です。年齢は25歳です。"と出力されます
$person2->introduce();//"私の名前は花子です。年齢は30歳です。"と出力されます

