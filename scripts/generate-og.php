<?php

// Usage: php scripts/generate-og.php /path/to/a/licensed/font.ttf
$font = $argv[1] ?? null;
if (! $font || ! is_file($font)) {
    fwrite(STDERR, "Pass a local TrueType font path. The generated PNG is already bundled.\n");
    exit(1);
}
$im = imagecreatetruecolor(1200, 630);
$ink = imagecolorallocate($im, 44, 46, 60);
$coral = imagecolorallocate($im, 253, 111, 99);
$white = imagecolorallocate($im, 255, 255, 255);
$muted = imagecolorallocate($im, 191, 193, 205);
imagefill($im, 0, 0, $ink);
imagefilledrectangle($im, 65, 65, 120, 120, $coral);
imagesetthickness($im, 3);
for ($i = 0; $i < 5; $i++) {
    $h = [12, 24, 36, 24, 12][$i];
    imageline($im, 77 + $i * 8, 93 - $h / 2, 77 + $i * 8, 93 + $h / 2, $white);
}
imagettftext($im, 27, 0, 140, 103, $white, $font, 'ovozmind AI');
imagettftext($im, 14, 0, 67, 230, $coral, $font, 'РЕЧЕВАЯ АНАЛИТИКА ДЛЯ КОНТАКТ-ЦЕНТРОВ');
imagettftext($im, 52, 0, 61, 325, $white, $font, 'Контроль качества');
imagettftext($im, 52, 0, 61, 405, $white, $font, 'звонков');
imagettftext($im, 21, 0, 65, 518, $muted, $font, 'Оценка звонков по стандартам вашей компании');
for ($i = 0; $i < 21; $i++) {
    $h = (int) (20 + abs(sin($i * .7)) * 65);
    imagefilledrectangle($im, 720 + $i * 18, (int) (120 - $h / 2), 726 + $i * 18, (int) (120 + $h / 2), $coral);
}
imagepng($im, __DIR__.'/../public/images/og-cover.png');
