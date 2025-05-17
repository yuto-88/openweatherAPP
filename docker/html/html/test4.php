<?php
//calc.php

echo "数値1を入力してください:";
$num1=floatval(trim(fgets(STDIN)));
echo "演算子を選択してくださ(+,-,+,/):";
$operator=trim(fgets(STDIN));

echo "数値2を入力してください:";
$num2=floatval(trim(fgets(STDIN)));

$result=0;

//演算子に応じて計算を実行
switch ($operator) {
    case'+':
        $result = $num1 + $num2;//加算cds
        break;
    case '-':
        $result = $num1 - $num2;//減算
        break;
    case'*':
        $result = $num1 * $num2;//乗算
        break;
    case'/':
        if ($num2 != 0) {
            $result = $num1 / $num2;//除算
        } else {
            echo "ゼロ除算エラー";
            exit;
        }
}
        //結果を表示
        echo "計算結果:" . $result;


