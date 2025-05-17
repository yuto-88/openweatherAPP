<?php
//MySQLiを使った接続例
$conn=new mysqli("localhost","username",
    "password","database_name");

//PDOを使った接続例
$dsn=
    "mysql:host=localhost;dbname=database_name;charset=utf8mb4";
$pdo=new PDO($dsn,"username","password");

//MySQliを使ったデータ取得例
$sql="SELECT*FROM users";

$result=$conn->query($sql);

//PDOを使ったデータ取得例
$stmt=$pdo->query("SELECT*FROM users");
$result=$stmt->fetchAll(PDO::FETCH_ASSOC);

//MySQLiを使ったデータ挿入例
$sql="INSERT INTO users(name,email)VALUES ('john','john@example.com')";
$conn->query($sql);

//PDOを使ったデータ更新例
$stmt=$pdo->prepare("UPDATE users SET name=?WHEREid=?");
$stmt->execute(["john Doe",1]);

//MySQLiを使ったプリペアステートメント例
$stmt=$conn->prepare("SELECT*FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

//PDOを使ったプリペアドステートメント例
$stmt=$pdo->prepare("SELECT*FROM users WHERE id=:id");
$stmt->bindValue(":id",$id,PDO::PARAM_INT);
$stmt->execute();