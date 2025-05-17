<?php

date_default_timezone_set('Asia/Tokyo');

$apiKey = 'b9eff02817a56544628784c5e3e1c4f8';
$city = 'Tokyo';
$units = 'metric';
$lang = 'ja';

$url = "https://api.openweathermap.org/data/2.5/forecast?q={$city}&appid={$apiKey}&units={$units}&lang={$lang}";

// APIからデータ取得
$response = file_get_contents($url);
$data = json_decode($response, true);
$forecastList = $data['list'];

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?= $city ?>の5日間天気予報</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f0f4f7;
            margin: 20px;
        }
        h1 {
            text-align: center;
        }
        .day-block {
            background: #ffffff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        .time-row {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 8px 0;
            flex-wrap: wrap;
        }
        .time-row:last-child {
            border-bottom: none;
        }
        .time {
            width: 80px;
        }
        .icon {
            width: 40px;
        }
        .temp {
            width: 100px;
        }
        .desc {
            flex: 1;
        }
        .precip {
            width: 150px;
            font-size: 0.9em;
            color: #555;
        }
    </style>
</head>
<body>

<h1><?= $city ?>の5日間（3時間ごと）天気予報</h1>

<?php
$grouped = [];

// 日付ごとにグループ化
foreach ($forecastList as $entry) {
    $dt = new DateTime("@{$entry['dt']}");
    $dt->setTimezone(new DateTimeZone('Asia/Tokyo'));
    $date = $dt->format("Y-m-d");
    $time = $dt->format("H:i");

    $grouped[$date][] = [
        'time' => $time,
        'icon' => $entry['weather'][0]['icon'],
        'desc' => $entry['weather'][0]['description'],
        'temp' => $entry['main']['temp'],
        'feels_like' => $entry['main']['feels_like'],
        'rain' => $entry['rain']['3h'] ?? 0,
        'snow' => $entry['snow']['3h'] ?? 0
    ];
}

// グループ化されたデータを表示
foreach ($grouped as $date => $entries): ?>
    <div class="day-block">
        <h2><?= $date ?></h2>
        <?php foreach ($entries as $e): ?>
            <div class="time-row">
                <div class="time"><?= $e['time'] ?></div>
                <img class="icon" src="https://openweathermap.org/img/wn/<?= $e['icon'] ?>@2x.png" alt="">
                <div class="temp"><?= round($e['temp']) ?>℃</div>
                <div class="desc"><?= $e['desc'] ?></div>
                <div class="precip">
                    <?php if ($e['rain'] > 0): ?>
                        ☔ 降水量: <?= $e['rain'] ?> mm
                    <?php elseif ($e['snow'] > 0): ?>
                        ❄️ 降雪量: <?= $e['snow'] ?> mm
                    <?php else: ?>
                        降水なし
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

</body>
</html>
