<?php

$cids = trim(file_get_contents($argv[1]));
$cids = explode("\n", $cids);
$cids = array_map('intval', $cids);

$counts = array_count_values($cids);
arsort($counts);
$cids_by_freq = array_keys($counts);

$top = array_slice($cids_by_freq, 0, 3);
$bottom = array_slice($cids_by_freq, -3);

$top_prod = array_product($top);
$bottom_prod = array_product($bottom);

echo "p1: {$top_prod}\n";
echo "p2: {$bottom_prod}\n";
