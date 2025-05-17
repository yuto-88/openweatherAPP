<?php
session_start();

// ログインしていない場合はログイン画面へリダイレクト
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// ログインユーザー名を取得
$username = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ダッシュボード</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #f2f2f2;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 60px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 400px;
        }

        h1 {
            color: #333;
        }

        .username {
            font-weight: bold;
            color: #0073e6;
        }

        .logout-button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ff6666;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-button:hover {
            background-color: #cc4444;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>ようこそ、<span class="username"><?= htmlspecialchars($username) ?></span> さん！</h1>
    <p>ここでは学習進捗を確認したり、教材にアクセスしたりできます。</p>

    <form action="logout.php" method="post">
        <button type="submit" class="logout-button">ログアウト</button>
    </form>
</div>

</body>
</html>

