<?php
//プリペアドステートメントを使った例
$stmt=$pdo->prepare("SELECT*FROM users WHERE id=:id");
$stmt->bindValue(":id",$id,PDO::PARAM_INT);
$stmt->execute();

//ユーザー入力をエスケープする例
$name=htmlspecialchars($_POST["name"],ENT_QUOTES,"UTF-8");

//ワンタイムトークンを使った例
$token=bin2hex(random_bytes(32));
$_SESSION["token"]=$token;

<form action="process.php"method="post">
    <input type="hidden"name="token"value="<?php echo $token; ?>">
    ...
</form>

//パスワードのハッシュ化例
$password_hash=password_hash($password,PASSWORD_DEFAULT);