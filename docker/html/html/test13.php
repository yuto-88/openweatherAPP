<?php
class Animal{
    protected $name;


    public function __construct($name){
        $this->name=$name;
    }

    public function intro(){
        echo "私は動物の".$this->name."です。";
    }
}

class Dog extends Animal{
    public function intro(){
        echo "私は犬の".$this->name."です。";
    }
}
$dog=new Dog("ポチ");
$dog->intro();//"私は犬のポチです。"と出力されます