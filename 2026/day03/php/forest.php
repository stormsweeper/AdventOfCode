<?php

$map = trim(file_get_contents($argv[1]));
$map = explode("\n", $map);

const TREE = '#';

define('MAX_X', strlen($map[0]));
define('MAX_Y', count($map));


function tree_at(int $x, int $y): bool {
    global $map;
    if ($x >= MAX_X || $x < 0) return false;
    if ($y >= MAX_Y || $y < 0) return false;

    return $map[$y][$x] === TREE;
}

function square_at(int $x, int $y, int $size): bool {
    global $map;

    if (!tree_at($x, $y)) return false;
    if (!tree_at($x + $size, $y)) return false;
    if (!tree_at($x, $y + $size)) return false;
    if (!tree_at($x + $size, $y + $size)) return false;

    return true;
}

function count_regular_squares(int $x, int $y): int {
    if (!tree_at($x, $y)) return 0;

    $count = 0;
    $max_delta = min(MAX_X - $x, MAX_Y - $y);
    for ($d = 1; $d < $max_delta; $d++) {
        $count += square_at($x, $y, $d);
    }
    return $count;
}

function count_rotated_squares(int $x, int $y): int {
    if (!tree_at($x, $y)) return 0;

    $count = 0;

    $max_d1 = MAX_X - $x;
    $max_d2 = MAX_Y - $y;

    for ($d1 = 1; $d1 <= $max_d1; $d1++) {
        for ($d2 = 1; $d2 <= $max_d2; $d2++) {
            $count += rotated_square_at($x, $y, $d1, $d2);
        }
    }

    return $count;
}

function rotated_square_at(int $x, int $y, int $d1, int $d2): bool {
    // $ox = $x; $oy = $y;
    // starting point
    if (!tree_at($x, $y)) return false;

    // right point
    $x += $d1; $y += $d2;
    if (!tree_at($x, $y)) return false;

    // bottom point
    $x -= $d2; $y += $d1;
    if (!tree_at($x, $y)) return false;

    // left point
    $x -= $d1; $y -= $d2;
    if (!tree_at($x, $y)) return false;

    // echo "$x,$y,$d1,$d2\n";
    return true;
}



$regular = $rotated = 0;

for ($scan_y = 0; $scan_y < MAX_Y - 1; $scan_y++) {
    for ($scan_x = 0; $scan_x < MAX_X - 1; $scan_x++) {
        $regular += count_regular_squares($scan_x, $scan_y);
        $rotated += count_rotated_squares($scan_x, $scan_y);
    }
}

$p1 = $regular;
$p2 = $regular + $rotated;

echo "p1: {$p1}\n";
echo "p2: {$p2}\n";
