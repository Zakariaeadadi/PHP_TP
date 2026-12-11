<?php
// Génère l'image du code alphanumérique (extension GD requise) et stocke le code en session
session_start();

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789'; // sans caractères ambigus (O/0, I/l/1)
$code = '';
for ($i = 0; $i < 5; $i++) $code .= $chars[random_int(0, strlen($chars) - 1)];
$_SESSION['cap_code'] = $code;

$w = 100; $h = 30;
$img = imagecreatetruecolor($w, $h);
imagefilledrectangle($img, 0, 0, $w, $h, imagecolorallocate($img, 240, 242, 247));
for ($i = 0; $i < 6; $i++) {
    imageline($img, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h),
        imagecolorallocate($img, random_int(120, 200), random_int(120, 200), random_int(120, 200)));
}
for ($i = 0; $i < 80; $i++) imagesetpixel($img, random_int(0, $w), random_int(0, $h), imagecolorallocate($img, 150, 150, 150));
for ($i = 0; $i < 5; $i++) {
    imagestring($img, 5, 8 + $i * 18, random_int(4, 10), $code[$i],
        imagecolorallocate($img, random_int(0, 100), random_int(0, 100), random_int(0, 130)));
}
$big = imagecreatetruecolor($w * 2, $h * 2);
imagecopyresampled($big, $img, 0, 0, 0, 0, $w * 2, $h * 2, $w, $h);

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($big);
