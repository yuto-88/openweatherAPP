<?php
$name=$_POST["name"];
$email=$_POST["email"];
echo "名前:".$name."<br>";
echo "メールアドレス:".$email;
$name=htmlspecialchars($_POST["name"]);
$email=filter_var($_POST["email"],FILTER_SANITIZE_EMAIL);


//ユーザー入力のバリデーション
if(empty($name)||empty($email)){
    echo "名前とメールアドレスは必須項目です。";
    exit;
}

//メールアドレスの形式チェック
if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo "無効なメールアドレスです。";
    exit;
}


//ここで、データベースへの保存などの処理を行う
//セッションの開始
session_start();

//セッションへのデータ保存
$_SESSION["username"]="john";
$_SESSION["email"]="john@example.com";

//セッションからのデータ取得
echo "ユーザー名:" .$_SESSION["username"]."<br>";
echo "メールアドレス:".$_SESSION["email"];

//セッションの破棄

session_destroy();

//クッキーの設定
setcookie("language","ja",time()+3600,"/");

//クッキーからのデータの取得
if (isset($_COOKIE["language"])) {
    echo "選択された言語:" . $_COOKIE["language"];
}else{
    echo "言語が選択されていません。";
}