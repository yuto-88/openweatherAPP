<?php
$a=10;
$b=3;
echo  $a+$b;//13
echo "<br>";
echo  $a-$b;//7
echo "<br>";
echo  $a*$b;//30
echo "<br>";
echo  $a/$b;//3.3333333333333333
echo "<br>";
echo  $a%$b;//1
echo "<br>";
$a +=5;//$a=$a+5と同じ
echo $a;//15
echo "<br>";
$b="10";
var_dump($a==$b);//bool(true)
var_dump($a==$b);//bool(false)
var_dump($a!=$b);//bool(false)
var_dump($a!==$b);//bool(true)
$age=20;
echo "<br>";
if($age>=18) {
    echo "未成年です";
}else{
    echo "未成年です";
}
echo "<br>";
for ($i = 0; $i < 5; $i++){
    echo $i;
}
echo "<br>";
$i=0;
while ($i<5){
    echo $i;
    $i++;
}
echo "<br>";
$i=0;
do{
    echo $i;
    $i++;
}while($i<5);
echo "<br>";
for ($i=0;$i<5;$i++){
    if ($i===3){
        continue;
    }
    echo $i;
}
//実行結果:012
