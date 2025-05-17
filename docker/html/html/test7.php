<?php
$content=file_get_contents("sample.txt");
echo $content;
$content="Hello,world!";
file_get_contents("output.txt",$content);
$content="This is a new line.";
file_get_contents("output.txt",$content,FILE_APPEND);
$file=fopen("sample.txt","r");
if ($file) {
    while (($line = fgets($file)) !== false) {
        echo $line;
    }
    fclose($file);
}else{
    echo "ファイルを開くことができません。";
}
$file=fopen("nonexistent.txt","r");
if (!$file){
    die("ファイルを開くことができません。");
}
$file=@fopen("nonexistent.txt","r");
if (!$file){
    echo "ファイルを開くことができません。";
}

