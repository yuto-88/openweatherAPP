<?php

// 画像の幅と高さを設定
$width = 400;
$height = 200;

// 新しい画像を作成
$image = imagecreatetruecolor($width, $height);

// 色を作成
$background = imagecolorallocate($image, 255, 255, 255); // 白
$textColor = imagecolorallocate($image, 0, 0, 0); // 黒

// 背景を塗りつぶす
imagefilledrectangle($image, 0, 0, $width, $height, $background);

// テキストを描画
$fontSize = 5;
$text = "Hello, PHP!";
$textX = ($width - imagefontwidth($fontSize) * strlen($text)) / 2;
$textY = ($height - imagefontheight($fontSize)) / 2;
imagestring($image, $fontSize, $textX, $textY, $text, $textColor);

// 画像を出力
header("Content-Type: image/png");
imagepng($image);

// メモリの解放
imagedestroy($image);

