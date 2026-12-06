<?php

// quadratic but who cares?
$waypoints = 'roygbv';
$dists = [];
for ($f = 0; $f < 6; $f++) {
    $fw = $waypoints[$f];
    $dists[$fw] = [];

    for ($t = 0; $t < 6; $t++) {
        $d = $t - $f;
        if ($d < 1) $d += 6;
        $tw = $waypoints[$t];
        $dists[$fw][$tw] = $d;
    }
}

$current_waypoint = 'r';
$travel = 0;

$prog = trim(file_get_contents($argv[1]));
$eol = strlen($prog);
$ptr = 0;

while ($ptr < $eol) {
    $next_waypoint = $prog[$ptr];

    $travel += $dists[$current_waypoint][$next_waypoint];
    $current_waypoint = $next_waypoint;

    $ptr++;
}

echo "p1: {$travel}\n";
