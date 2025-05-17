<?php
$mesage="Hello world";
print_r($mesage);
$age =25;
$temperature=-10;
$price=10.99;
$pi=3.14159;
$is_student=true;
$has_children=false;
$numbers=[1,2,3,4,5];
$fruits=["apple","banana","orange"];
$student=[
    "name"=>"Alice",
    "age"=>20,
    "major"=>"Computer Science"
];
print_r($student);
$person=new Person("Bob",30);
$var = null;
$name="john";
echo gettype($name);//"string"と出力されます
$count="10";
$count=(int)$count;//文字列から整数へ変換
