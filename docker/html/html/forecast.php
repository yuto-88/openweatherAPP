<?php
date_default_timezone_set('Asia/Tokyo');

$apiKey = 'b9eff02817a56544628784c5e3e1c4f8';
$city = isset($_GET['city']) && $_GET['city'] !== '' ? htmlspecialchars($_GET['city']) : 'Tokyo';
$units = 'metric';
$lang = 'ja';

$url = "https://api.openweathermap.org/data/2.5/forecast?q={$city}&appid={$apiKey}&units={$units}&lang={$lang}";
$response = @file_get_contents($url);
$data = $response ? json_decode($response, true) : null;
$forecastList = $data['list'] ?? [];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $city ?>の5日間天気予報</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+JP&display=swap');

        body {
            font-family: 'Noto Sans JP', sans-serif;
            background: #e6f2ff;
             margin: 20px;
            color: #222;
        }
        h1 {
            text-align: center;
            color: #0077cc;
            margin-bottom: 15px;
        }
        a {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            color: #005fa3;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #003d66;
            text-decoration: underline;
        }
        .day-block {
            background: #ffffff;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: 1px solid #cce0ff;
        }
        .day-block h2 {
            color: #004080;
            margin-top: 0;
            margin-bottom: 12px;
            font-weight: 700;
            border-bottom: 2px solid #0077cc;
            padding-bottom: 6px;
        }
        .time-row {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #d9e6f7;
            padding: 8px 0;
            flex-wrap: wrap;
        }
        .time-row:last-child {
            border-bottom: none;
        }
        .time {
            width: 70px;
            color: #005fa3;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .icon {
            width: 40px;
            height: 40px;
            margin: 0 10px;
            flex-shrink: 0;
        }
        .temp {
            width: 80px;
            color: #0077cc;
            font-weight: 700;
        }
        .desc {
            flex: 1;
            font-size: 0.95rem;
            color: #33475b;
        }
        .precip {
            width: 140px;
            font-size: 0.9em;
            color: #336699;
            font-weight: 600;
        }
        @media (max-width: 480px) {
            .time-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .time, .temp, .precip {
                width: auto;
                margin-bottom: 4px;
            }
            .icon {
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>

<h1><?= $city ?>の5日間（3時間ごと）天気予報</h1>
<a href="current.php?city=<?= urlencode($city) ?>">◀ 現在の天気へ戻る</a>

<?php
$grouped = [];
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
