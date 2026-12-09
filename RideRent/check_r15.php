<?php
$f = "c:/xampp/htdocs/RideRent/frontend/public/images/vehicles/yamaha-r15/1-side.jpg";
$im = imagecreatefromjpeg($f);
$w = imagesx($im); $h = imagesy($im);
$minY = 9999; $maxY = 0; $minX = 9999; $maxX = 0;
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $c = imagecolorat($im, $x, $y);
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        if ($r < 250 || $g < 250 || $b < 250) {
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
        }
    }
}
echo "yamaha-r15: {$w}x{$h} | X: $minX..$maxX, Y: $minY..$maxY\n";

