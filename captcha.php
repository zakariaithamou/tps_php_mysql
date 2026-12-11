<?php
session_start();


$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}

$_SESSION['captcha_code'] = $code;


$width = 160;
$height = 50;

if (!extension_loaded('gd')) {
    header('Content-Type: image/svg+xml');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '">';
    echo '<rect width="100%" height="100%" fill="#f0f4f8"/>';
    echo '<g stroke="#94a3b8" stroke-width="1">';
    for ($i = 0; $i < 6; $i++) {
        echo '<line x1="' . random_int(0, $width) . '" y1="' . random_int(0, $height) . '" x2="' . random_int(0, $width) . '" y2="' . random_int(0, $height) . '"/>';
    }
    echo '</g>';
    echo '<text x="80" y="32" text-anchor="middle" fill="#1e3a8a" font-family="Arial, sans-serif" font-size="24" font-weight="bold" letter-spacing="4">' . htmlspecialchars($code, ENT_XML1) . '</text>';
    echo '</svg>';
    exit;
}

$image = imagecreatetruecolor($width, $height);


$bgColor = imagecolorallocate($image, 240, 244, 248);
$textColor = imagecolorallocate($image, 30, 58, 138);
$noiseColor = imagecolorallocate($image, 148, 163, 184);

imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);


for ($i = 0; $i < 6; $i++) {
    imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $noiseColor);
}
for ($i = 0; $i < 80; $i++) {
    imagesetpixel($image, rand(0, $width), rand(0, $height), $noiseColor);
}


imagestring($image, 5, 52, 17, $code, $textColor);


header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($image);
imagedestroy($image);