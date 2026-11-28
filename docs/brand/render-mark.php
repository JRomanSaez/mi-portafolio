<?php

/**
 * Dibuja la «G» de la corporación Genius en PNG (y el favicon .ico) con los colores de una línea de
 * negocio: el mismo trazo que components/brand-mark.blade.php (viewBox 40×40), para correos y favicons,
 * donde el SVG no siempre vale. Ver docs/BRAND.md.
 *
 * Uso: php docs/brand/render-mark.php <de> <a> <punto> <salida.png> [px=96] [favicon.ico]
 *   de / a: degradado del fondo (brand-500 → brand-800); punto: brand-300.  Ej. (Order):
 *   php docs/brand/render-mark.php 2890b0 15506c 7fc3d9 public/img/brand/genius-order-mark.png 96
 */
[, $from, $to, $dot, $out] = $argv + [null, null, null, null, null];
$px = (int) ($argv[5] ?? 96);
$ico = $argv[6] ?? null;
if (! $out) {
    fwrite(STDERR, "Uso: php render-mark.php <de> <a> <punto> <salida.png> [px] [favicon.ico]\n");
    exit(1);
}
$rgb = fn (string $hex) => array_map('hexdec', str_split(ltrim($hex, '#'), 2));
[$f, $t, $d] = [$rgb($from), $rgb($to), $rgb($dot)];

$S = 640;
$k = $S / 40;
$im = imagecreatetruecolor($S, $S);
imagealphablending($im, false);
imagesavealpha($im, true);
imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
imagealphablending($im, true);

// Fondo: cuadrado redondeado (rx 11) con degradado en diagonal.
$r = 11 * $k;
for ($y = 0; $y < $S; $y++) {
    for ($x = 0; $x < $S; $x++) {
        $cx = min(max($x, $r), $S - $r);
        $cy = min(max($y, $r), $S - $r);
        if (($x - $cx) ** 2 + ($y - $cy) ** 2 > $r * $r) {
            continue;
        }
        $p = ($x + $y) / (2 * $S);
        imagesetpixel($im, $x, $y, imagecolorallocate($im, ...array_map(fn ($a, $b) => (int) round($a + ($b - $a) * $p), $f, $t)));
    }
}
// «G»: arco de centro (20,20) y radio 9 desde arriba a la derecha, abierto, y la barra hacia dentro (trazo 3.6, puntas redondas).
$white = imagecolorallocate($im, 255, 255, 255);
$w = (int) round(3.6 * $k);
$stroke = function (array $pts) use ($im, $white, $w, $k) {
    for ($i = 1; $i < count($pts); $i++) {
        [$x1, $y1] = $pts[$i - 1];
        [$x2, $y2] = $pts[$i];
        $n = max(1, (int) (hypot($x2 - $x1, $y2 - $y1) * $k));
        for ($j = 0; $j <= $n; $j++) {
            imagefilledellipse($im, (int) round(($x1 + ($x2 - $x1) * $j / $n) * $k), (int) round(($y1 + ($y2 - $y1) * $j / $n) * $k), $w, $w, $white);
        }
    }
};
$g = [];
for ($a = -37.7; $a >= -347.5; $a -= 2) {
    $g[] = [20 + 9 * cos(deg2rad($a)), 20 + 9 * sin(deg2rad($a))];
}
$g[] = [29, 22];
$g[] = [20.8, 22];
$stroke($g);
// Punto de acento (brand-300).
imagefilledellipse($im, (int) round(28.6 * $k), (int) round(11.4 * $k), (int) round(5.2 * $k), (int) round(5.2 * $k), imagecolorallocate($im, ...$d));

$png = function (int $size) use ($im, $S): string {
    $o = imagecreatetruecolor($size, $size);
    imagealphablending($o, false);
    imagesavealpha($o, true);
    imagefill($o, 0, 0, imagecolorallocatealpha($o, 0, 0, 0, 127));
    imagecopyresampled($o, $im, 0, 0, 0, 0, $size, $size, $S, $S);
    ob_start();
    imagepng($o);

    return ob_get_clean();
};
file_put_contents($out, $png($px));
if ($ico) {
    $entries = [];
    foreach ([16, 32, 48] as $s) {
        $entries[$s] = $png($s);
    }
    $dir = '';
    $data = '';
    $offset = 6 + 16 * count($entries);
    foreach ($entries as $s => $p) {
        $dir .= pack('CCCCvvVV', $s, $s, 0, 0, 1, 32, strlen($p), $offset + strlen($data));
        $data .= $p;
    }
    file_put_contents($ico, pack('vvv', 0, 1, count($entries)).$dir.$data);
}
