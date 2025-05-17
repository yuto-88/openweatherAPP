<?php
class Animal{
    protected $name;

    public function __construct($name){
        $this->name=$name;
    }
    public function eat(){
        echo $this->name."が食事をしています。";
    }
}

class Dog extends Animal{
    public function bark(){
       echo $this->name."が吠えています。";
    }
}

$dog=new Dog("ポチ");
$dog->eat();//"ポチが食事をしています。"と出力されます
$dog->bark();//"ポチが吠えています。"と出力されます

