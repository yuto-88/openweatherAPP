<?php

//shape_calculator.php
//図形の基本クラス
class Shape{
    protected $name;

    public function __construct($name){
        $this->name=$name;
    }

    public function getName(){
        return $this->name;
    }

    public function getArea(){
        return 0;
    }
}

//長方形クラス
class Rectangle extends Shape{
    private $width;
    private $height;

    public function __construct($width,$height){
        parent::__construct("長方形");
        $this->width=$width;
        $this->height=$height;
    }

    public function getArea(){
        return$this->width*$this->height;
    }
}

//円クラス
class Circle extends Shape{
    private $radius;


    public function __construct($radius){
        parent::__construct("円");
        $this->radius=$radius;
    }
    public function getArea(){
        return pi()*pow($this->radius,2);
    }
}

//三角形クラス
class Triangle extends Shape{
    private $base;
    private $height;


    public function __construct($base,$height){
        parent::__construct("三角形");
        $this->base=$base;
        $this->height=$height;
    }

    public function getArea(){
        return $this->base*$this->height/2;
    }
}

//図形オブジェクトの配列を作成
$shapes=[
    new Rectangle(5,10),
    new Circle(7),
    new Triangle(6,8)
];

//各図形の面積を計算して表示
foreach ($shapes as $shape){
    $name=$shape->getName();
    $area=$shape->getArea();
    echo "{$name}の面積: {$area}\n";
}
