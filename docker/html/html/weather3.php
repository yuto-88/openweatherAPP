<?php

date_default_timezone_set('Asia/Tokyo');

// 初期値
$lat = $lon = $cityName = $country = $state = '';
$error = '';

$apiKey = 'b9eff02817a56544628784c5e3e1c4f8';

// 入力処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $city = trim($_POST['city'] ?? '');

    if ($city) {
        $url = "https://api.openweathermap.org/geo/1.0/direct?q=" . urlencode($city) . "&limit=1&appid={$apiKey}";
        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if (!$data || empty($data[0])) {
            $error = '都市情報が見つかりませんでした。';
        } else {
            $location = $data[0];
            $lat = $location['lat'];
            $lon = $location['lon'];
            $cityName = $location['name'];
            $country = $location['country'];
            $state = $location['state'] ?? '';
        }
    } else {
        $error = '都市名を入力してください。';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>都市の緯度・経度 検索</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 30px;
            background: #f0f4f7;
        }
        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 500px;
        }
        h1 {
            margin-top: 0;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 8px;
            font-size: 1em;
            width: 80%;
            margin-right: 10px;
        }
        input[type="submit"] {
            padding: 8px 16px;
            font-size: 1em;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>都市の緯度・経度を調べる</h1>
    <form method="post">
        <input type="text" name="city" placeholder="例: Tokyo, Osaka" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
        <input type="submit" value="検索">
    </form>

    <?php if ($error): ?>
        <p class="error">⚠ <?= htmlspecialchars($error) ?></p>
    <?php elseif ($cityName): ?>
        <h2><?= htmlspecialchars($cityName) ?> の位置情報</h2>
        <p>🌏 国: <?= htmlspecialchars($country) ?></p>
        <?php if ($state): ?>
            <p>🏙 州・都道府県: <?= htmlspecialchars($state) ?></p>
        <?php endif; ?>
        <p>🧭 緯度 (lat): <?= $lat ?></p>
        <p>🧭 経度 (lon): <?= $lon ?></p>
    <?php endif; ?>
</div>

</body>
</html>
