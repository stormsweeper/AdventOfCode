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

function runprog(string $prog): int {
    global $dists;
    $current_waypoint = 'r';
    $travel = 0;
    $eol = strlen($prog);
    $ptr = 0;

    while ($ptr < $eol) {
        $next_waypoint = $prog[$ptr];

        $travel += $dists[$current_waypoint][$next_waypoint];
        $current_waypoint = $next_waypoint;

        $ptr++;
    }
    return $travel;
}

function optimizeprog(string $prog): string {
    $opt = '';
    $optorder = 'rvbgyo';
    $counts = count_chars($prog, 1);
    for ($i = 0; $i < 6; $i++) {
        $w = $optorder[$i];
        $c = $counts[ord($w)] ?? 0;
        if ($c < 1) continue;
        $opt .= str_repeat($w, $c);
    }
    return $opt;
}

$prog = trim(file_get_contents($argv[1]));

$p1 = runprog($prog);

echo "p1: {$p1}\n";

$p2 = runprog(optimizeprog($prog));

echo "p2: {$p2}\n";
