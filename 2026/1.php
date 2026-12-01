<?php

$inputs = [];

echo 'input...' . PHP_EOL;
while ($line = readline()) {
    $inputs[$line] ??= 0;
    $inputs[$line]++;
}
echo 'progressing...' . PHP_EOL;

asort($inputs);
$top_inputs = array_reverse(array_keys($inputs));
$highest_inputs = [
    $top_inputs[0],
    $top_inputs[1],
    $top_inputs[2],
];

$times_of_top_keys = array_reduce(
    $highest_inputs,
    fn($carry, $key) => $carry * $key,
    1
);

echo 'top 3: ' . json_encode($highest_inputs) . PHP_EOL;
echo 'Multiplying these IDs together gives ' . $times_of_top_keys . PHP_EOL;

$bottom_inputs = array_keys($inputs);
$lowest_inputs = [
    $bottom_inputs[0],
    $bottom_inputs[1],
    $bottom_inputs[2],
];

$times_of_bottom_keys = array_reduce(
    $lowest_inputs,
    fn($carry, $key) => $carry * $key,
    1
);

echo 'bottom 3: ' . json_encode($highest_inputs) . PHP_EOL;
echo 'Multiplying these IDs together gives ' . $times_of_bottom_keys . PHP_EOL;