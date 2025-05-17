<?php
function greet($name = "Guest"){
    echo "Hello,".$name."!";
}


greet();//"Hello,Guest!"と出力されます
//greet("john");//"Hello,john!"と出力されます
echo "<br>";
function sum(){
  $sum=0;
  foreach (func_get_args()as$arg){
      $sum +=$arg;
  }
  return$sum;
}

echo sum(1,2,3);//6と出力されます
echo sum(4,5,6,7);//22と出力されます
echo "<br>";
function add($a,$b){
    return $a+$b;
}

$result=add(3,5);
echo $result;//8と出力されます
