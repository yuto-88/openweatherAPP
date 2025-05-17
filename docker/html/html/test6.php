<?php
//word_stats.php
//テキストを取得
echo "テキストを入力してください(複数行可)。終了する場合は、空行で　Enterを押してください。\n";
$text="";
while (true){
    $line=trim(fgets(STDIN));
    if ($line===""){
        break;
    }
    $text.=$line." ";
}


//単語に分割
$words=preg_split("/[\s,\.]+/",$text);


//単語の出現回数数える
$words_counts=array();
foreach ($words as $word){
    $word=strtolower($word);
    if (array_key_exists($word,$words_counts)) {
        $words_counts[$word]++;
    }else{
        $words_counts[$word]=1;
    }
}


//結果を表示
echo "\n単語の出現回数:\n";
arsort($words_counts);//出現回数の降順でソート
foreach ($words_counts as $word=>$count){
    echo "world:$count\n";
}

//単語数と文字数を表示
$total_words=count($words);
$total_chars=mb_strlen($text);
echo "\n総単価数: $total_words\n";
echo "総文字数: $total_chars\n";

