<?php
$array = [];

for ($i = 0; $i < 20; $i++) {
    $array[] = rand(1, 50);
}

sort($array);

// Mean
$sum = 0;
foreach ($array as $num) {
    $sum += $num;
}
$mean = $sum / count($array);

// Median
$middle = floor(count($array) / 2);
$median = ($array[$middle - 1] + $array[$middle]) / 2;

// Mode
$frequency = [];
foreach ($array as $num) {
    if (!isset($frequency[$num])) {
        $frequency[$num] = 1;
    } else {
        $frequency[$num]++;
    }
}

$mode = array_search(max($frequency), $frequency);

echo "Mean: $mean <br>";
echo "Median: $median <br>";
echo "Mode: $mode <br>";
?>
