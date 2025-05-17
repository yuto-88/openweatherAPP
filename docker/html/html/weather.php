<?php

date_default_timezone_set('Asia/Tokyo');

// 入力された都市名を取得（なければ "Tokyo"）
$city = isset($_GET['city']) && $_GET['city'] !== '' ? htmlspecialchars($_GET['city']) : 'Tokyo';

$apiKey = 'b9eff02817a56544628784c5e3e1c4f8';
$units = 'metric';
$lang = 'ja';

$url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units={$units}&lang={$lang}";
$response = @file_get_contents($url); // エラー抑制つき
$data = $response ? json_decode($response, true) : null;

$background = 'default.jpg';
if ($data && isset($data['weather'][0])) {
    $hour = (int)date("G");
    $weatherMain = $data['weather'][0]['main'];

    if (in_array($weatherMain, ['Rain', 'Drizzle', 'Thunderstorm'])) {
        $background = 'rain.jpg';
    } elseif ($weatherMain === 'Snow') {
        $background = 'snow.jpg';
    } elseif ($hour >= 5 && $hour < 11) {
        $background = 'morning.jpg';
    } elseif ($hour >= 11 && $hour < 17) {
        $background = 'day.jpg';
    } elseif ($hour >= 17 && $hour < 19) {
        $background = 'sunset.jpg';
    } else {
        $background = 'night.jpg';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?= $city ?>の現在の天気</title>
    <style>
        body {
            font-family: sans-serif;
            background: url("images/<?= $background ?>") no-repeat center center fixed;
            background-size: cover;
            color: white;
            text-shadow: 1px 1px 2px black;
            padding: 2em;
        }
        .weather-box {
            background-color: rgba(0,0,0,0.6);
            padding: 20px;
            border-radius: 10px;
            width: 300px;
            margin: 0 auto;
        }
        .icon {
            width: 50px;
        }
        .form-box {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 5px;
            font-size: 1em;
        }
        input[type="submit"] {
            padding: 5px 10px;
            font-size: 1em;
        }
    </style>
</head>
<body>

<div class="form-box">
    <form method="get">
        <label>都市名を入力: </label>
        <input type="text" name="city" placeholder="例: Osaka" value="<?= htmlspecialchars($city) ?>">
        <input type="submit" value="検索">
    </form>
</div>

<?php if ($data && isset($data['main'])): ?>
<div class="weather-box">
    <h2><?= htmlspecialchars($data['name']) ?> の現在の天気</h2>
    <p>
        <img class="icon" src="https://openweathermap.org/img/wn/<?= $data['weather'][0]['icon'] ?>@2x.png" alt="">
        <?= htmlspecialchars($data['weather'][0]['description']) ?>
    </p>
    <p>🌡 気温: <?= $data['main']['temp'] ?> ℃</p>
    <p>🤒 体感温度: <?= $data['main']['feels_like'] ?> ℃</p>
    <p>💧 湿度: <?= $data['main']['humidity'] ?>%</p>
    <p>📅 時間: <?= date("Y-m-d H:i", $data['dt']) ?></p>
</div>
<?php else: ?>
    <p style="text-align:center;">天気情報を取得できませんでした。都市名を確認してください。</p>
<?php endif; ?>

</body>
</html>
