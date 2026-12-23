<?php

$btns = trim(file_get_contents($argv[1]));
$btns = explode(' ', $btns);
$btns = array_combine($btns, $btns);
$btns = array_map(
    function($def): callable {
        if ($def === '[oct]')  return function($val) { return intval(decoct($val)); };
        if ($def === '[bksp]') return function($val) { return floor($val / 10); };

        if (strlen($def) === 3) {
            $add = intval($def[1]);
            return function($val) use ($add) { return $val * 10 + $add; };
        }

        if ($def[1] === '*') {
            $op = intval($def[2]);
            return function($val) use ($op) { return $val * $op; };
        }

        if ($def[1] === '/') {
            $op = intval($def[2]);
            return function($val) use ($op) { return floor($val / $op); };
        }

        if ($def[2] === '-') {
            $from = $def[1];
            $to = $def[4];
            return function($val) use ($from, $to) { return intval(strtr($val, $from, $to), 10); };
        }

        throw new Exception('wat ' . $def);
    },
    $btns
);

$poss = [];

foreach ($btns as $btn_a) {
    foreach ($btns as $btn_b) {
        foreach ($btns as $btn_c) {
            $val = 0;
            $val = $btn_a($val);
            $val = $btn_b($val);
            $val = $btn_c($val);
            $poss[$val] = $val;
        }
    }
}

$p1 = array_sum($poss);
echo "p1: {$p1}\n";

//

$poss = $checked = $calculated = [];

$to_check = [0];

// function calc_all(int $val) {
//     global $poss, $calculated, $btns;
//     if (isset($calculated[$val])) return;

//     foreach ($btns as $btn) {
//         $next = $btn($val);
//         if ($next === 0) continue;
//         if ($next > 9999) $next = $val;
//         $poss[$next] = $next;
//         calc_all($next);
//     }

//     $calculated[$val] = $val;
// }

while ($to_check) {
    $val = array_pop($to_check);
    if (isset($calculated[$val])) continue;

    foreach ($btns as $btn => $fn) {
        $res = $fn($val);
        if ($res > 9999) $res = $val;

        $poss[$res] = $res;
        $calculated[$val][$btn] = $res;
        if (!isset($calculated[$res])) $to_check[] = $res;
    }
}

$p2 = array_sum($poss);
echo "p2: {$p2}\n";
