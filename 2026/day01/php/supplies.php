<?php

$cids = trim(file_get_contents($argv[1]));
$cids = explode("\n", $cids);
$cids = array_map('intval', $cids);

$counts = array_count_values($cids);
arsort($counts);

$top = array_slice(array_keys($counts), 0, 3);

$prod = array_product($top);

echo "p1: {$prod}\n";
