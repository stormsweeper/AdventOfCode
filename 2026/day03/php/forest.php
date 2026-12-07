<?php

$map = trim(file_get_contents($argv[1]));
$map = explode("\n", $map);

const TREE = '#';

define('MAX_X', strlen($map[0]));
define('MAX_Y', count($map));


function tree_at(int $x, int $y): bool {
    global $map;
    if ($x >= MAX_X) return false;
    if ($y >= MAX_Y) return false;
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

$found = [];

for ($scan_y = 0; $scan_y < MAX_Y - 1; $scan_y++) {
    for ($scan_x = 0; $scan_x < MAX_X - 1; $scan_x++) {
        if (!tree_at($scan_x, $scan_y)) continue;

        $max_delta = min(MAX_X - $scan_x, MAX_Y - $scan_y);
        for ($d = 1; $d < $max_delta; $d++) {
            if (square_at($scan_x, $scan_y, $d)) {
                $found[] = [$scan_x, $scan_y, $d];
            }
        }
    }
}

$p1 = count($found);

echo "p1: {$p1}\n";
