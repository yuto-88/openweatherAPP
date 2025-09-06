<?php
date_default_timezone_set('Asia/Tokyo');

$city = isset($_GET['city']) && $_GET['city'] !== '' ? htmlspecialchars($_GET['city']) : 'Tokyo';

$apiKey = 'b9eff02817a56544628784c5e3e1c4f8';
$units = 'metric';
$lang = 'ja';

$url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units={$units}&lang={$lang}";
$response = @file_get_contents($url);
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $city ?>の現在の天気</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap');

        body {
            margin: 0;
            font-family: 'Noto Sans JP', sans-serif;
            background: url("images/<?= $background ?>") no-repeat center center fixed;
            background-size: cover;
            color: #222;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5em 1em;
            background-color: rgba(255, 255, 255, 0.8);
            background-blend-mode: lighten;
        }
        .container {
            max-width: 400px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 25px 30px;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }
        h1 {
            margin-bottom: 1em;
            color: #0077cc;
            font-weight: 700;
        }
        form {
            margin-bottom: 1.5em;
            display: flex;
            justify-content: center;
            gap: 8px;
        }
        input[type="text"] {
            flex-grow: 1;
            padding: 10px 14px;
            font-size: 1rem;
            border: 2px solid #0077cc;
            border-radius: 6px;
            outline-offset: 2px;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus {
            border-color: #005fa3;
            background: #e6f0fa;
        }
        input[type="submit"] {
            padding: 10px 18px;
            font-size: 1rem;
            color: white;
            background-color: #0077cc;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #005fa3;
        }
        .weather-box {
            background-color: #f9f9f9;
            padding: 20px 15px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            color: #333;
            text-align: left;
        }
        .weather-box h2 {
            margin-top: 0;
            color: #004d80;
        }
        .weather-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        .icon {
            width: 60px;
            height: 60px;
        }
        p {
            margin: 8px 0;
            font-size: 1rem;
        }
        .link-forecast {
            margin-top: 20px;
            display: block;
            color: #0077cc;
            text-decoration: none;
            font-weight: 600;
        }
        .link-forecast:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            input[type="text"], input[type="submit"] {
                font-size: 0.9rem;
            }
            .weather-info {
                flex-direction: column;
                align-items: flex-start;
            }
            .icon {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1><?= $city ?> の現在の天気</h1>

    <form method="get" role="search" aria-label="都市名検索フォーム">
        <input type="text" name="city" placeholder="例: Osaka" value="<?= htmlspecialchars($city) ?>" aria-label="都市名入力">
        <input type="submit" value="検索" aria-label="検索ボタン">
    </form>

    <?php if ($data && isset($data['main'])): ?>
        <div class="weather-box" role="region" aria-live="polite" aria-label="天気情報">
            <h2><?= htmlspecialchars($data['name']) ?> の天気詳細</h2>
            <div class="weather-info">
                <img class="icon" src="https://openweathermap.org/img/wn/<?= $data['weather'][0]['icon'] ?>@2x.png" alt="<?= htmlspecialchars($data['weather'][0]['description']) ?>">
                <p><?= htmlspecialchars($data['weather'][0]['description']) ?></p>
            </div>
            <p>🌡 気温: <strong><?= $data['main']['temp'] ?> ℃</strong></p>
            <p>🤒 体感温度: <strong><?= $data['main']['feels_like'] ?> ℃</strong></p>
            <p>💧 湿度: <strong><?= $data['main']['humidity'] ?>%</strong></p>
            <p>📅 時間: <strong><?= date("Y-m-d H:i", $data['dt']) ?></strong></p>
        </div>
    <?php else: ?>
        <p style="color:#cc0000; font-weight:bold;">天気情報を取得できませんでした。都市名を確認してください。</p>
    <?php endif; ?>

    <a class="link-forecast" href="forecast.php?city=<?= urlencode($city) ?>">▶ 5日間天気予報へ</a>
</div>

</body>
</html>
