<?php
$fruits=array("apple","banana","orange");
$numbers=[1,2,3,4,5];
$mixed=[1,"apple",true,null];
echo $fruits[0];//"apple"と出力されます
echo $numbers[3];//4と出力されます
echo "<br>";
$fruits[1]="grape";
print_r($fruits);//Array([0]=>apple[1]=>grape[2] => orange)と出力されます
$fruits[]="mango";
print_r($fruits);//Array([0]=>apple[1]=>grape[2]=>orange[3]=>mango)と出力されます。
unset($fruits[1]);
print_r($fruits);//Array([0]=>apple[2]=>orange[3]=>mango)と出力されます
echo "<br>";
echo count($fruits);//3と出力されます
echo "<br>";
$fruits=["apple","banana","orange"];


foreach ($fruits as $fruit){
    echo  $fruit."\n";
}

//出力結果:
//apple
//banana
//orange
echo "<br>";
$fruits=["apple","banana","orange"];


foreach ($fruits as $key=>$value){
    echo $key.":".$value."\n";
}

//出力結果:
//0: apple
//1: banana
//2: orange
echo "<br>";$student=[
    "name"=>"Alice",
    "age"=>20,
    "major"=>"Computer Science"
];


foreach ($student as $key=>$value){
    echo  $key.":".$value."\n";
}


//出力結果:
//name:Alice
//age:20
//major:Computer Science
echo "<br>";
$numbers=[1,2,3,4,5];


foreach ($numbers as &$number){
    $number*=2;
}


print_r($numbers);

//出力結果:
//Array
//(
//   [0]=>2
//   [1]=>4
//   [2]=>6
//   [3]=>8
//   [4]=>10
//)
echo "<br>";
$student=array(
    "name"=>"Alice",
    "age"=>20,
    "major"=>"Computer Science"
);

$scores=[
    "Math"=>85,
    "English"=>92,
    "Science"=>88
];
echo $student["name"];//"Alice"と出力されます
echo $scores["Math"];//85と出力されます
$student["age"]=21;
print_r($student);
//Array([name]=>Alice[age]=>21[major]=>Computer Science)と出力されます
echo "<br>";
$student["gender"]="female";
print_r($student);
//Array ([name]=>Alice[age]=>21[major]=>Computer Science[gender]=>female)と出力されます
unset($student["major"]);
print_r(($student));
//Array ([name]=>Alice{age]=>21[gender]=>female)と出力されます
foreach ($student as $key=>$value){
    echo $key.":".$value."\n";
}

//出力結果:
//name:Alice
//age:21
//gender:female
echo "<br>";
$first_name="john";
$last_name="Doe";
$full_name=$first_name." ".$last_name;
echo $full_name;//"john Doe"と出力されます
$string="Hello,world!";
$substring=substr($string,0,5);
echo $substring;//"Hello"と出力されます
$position=strpos($string,"world");
echo $position;//7と出力されます
$new_string=str_replace("world","PHP",$string);
echo $new_string;//"Hello,PHP!"と出力されます
$string="apple,banana,cherry";
$array=explode(",",$string);
print_r($array);
//Array[0]=>apple[1]=>banana[2]=>cherry)と出力されます

