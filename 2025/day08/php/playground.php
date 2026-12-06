<?php

function euclidean($a, $b) {
    [$x1, $y1, $z1] = sscanf($a, '%d,%d,%d'); 
    [$x2, $y2, $z2] = sscanf($b, '%d,%d,%d'); 

    return sqrt(
        pow($x1 - $x2, 2) +
        pow($y1 - $y2, 2) +
        pow($z1 - $z2, 2)
    );
}

$boxes = explode("\n", trim(file_get_contents($argv[1])));

$max_pairs = intval($argv[2] ?? 10);

$nearest = [];
$circuits = [];
$next_cid = 1;

$max = count($boxes);

// calc nearest boxes
for ($b1 = 0; $b1 < $max - 1; $b1++) {
    $box1 = $boxes[$b1];
    [, $nearest_dist1] = $nearest[$box1] ?? ['', INF];

    for ($b2 = $b1 + 1; $b2 < $max; $b2++) {
        if ($b1 === $b2) continue;
        $box2 = $boxes[$b2];
        [, $nearest_dist2] = $nearest[$box2] ?? ['', INF];
        // echo "a:{$box1} b:{$box2}\n";
        $dist = euclidean($box1, $box2);
        if ($dist < $nearest_dist1) {
            $nearest[$box1] = [$box2, $dist];
        }
        if ($dist < $nearest_dist2) {
            $nearest[$box2] = [$box1, $dist];
        }
    }

}

uasort(
    $nearest,
    // function($a, $b) { 
    //     $cmp = $b[1] <=> $a[1];
    //     if ($cmp === 0) {
    //         return $b[0] <=> $a[0];
    //     }
    //     return $cmp;
    // }
    function($a, $b) { 
        $cmp = $a[1] <=> $b[1];
        if ($cmp === 0) {
            return $a[0] <=> $b[0];
        }
        return $cmp;
    }
);

// make a new list of the boxes
// $boxes = array_keys($nearest);
// $boxes = array_combine($boxes, $boxes);

$n_pairs = 0;

// while ($boxes && $n_pairs < 10) {
//     $n_pairs++;
//     $b1 = array_pop($boxes);
//     if (isset($circuits[$b1])) continue;

//     $b2 = $nearest[$b1][0];
//     $cid = $circuits[$b2] ?? $next_cid++;
//     $circuits[$b1] = $circuits[$b2] = $cid;
// }

foreach ($nearest as $b1 => [$b2,]) {
    if ($n_pairs++ >= 10) break;
    if (isset($circuits[$b1]) && isset($circuits[$b2])) continue;

    $cid1 = $circuits[$b1] ?? 0;
    if ($cid1) {
        $circuits[$b2] = $cid1;
        continue;
    }

    $cid2 = $circuits[$b2] ?? 0;
    if ($cid2) {
        $circuits[$b1] = $cid2;
        continue;
    }

    $circuits[$b1] = $circuits[$b2] = $next_cid++;
}

$sizes = array_count_values($circuits);
rsort($sizes);

print_r($sizes);

$p1 = $sizes[0] * $sizes[1] * $sizes[2];

echo "p1: {$p1}\n";
