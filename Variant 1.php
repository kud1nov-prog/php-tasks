1. <?php
$arr = [3, 7, 1, 9, 4, 9, 2];

$minKey = 0; $maxKey = 0;
foreach ($arr as $i => $value) {
    if ($value < $arr[$minKey]) $minKey = $i;
    if ($value > $arr[$maxKey]) $maxKey = $i;
}

[$arr[$minKey], $arr[$maxKey]] = [$arr[$maxKey], $arr[$minKey]];

print_r($arr); 

2. <?php
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9],
];

$sum = 0;
for ($i = 0; $i < count($matrix); $i++) {
    $sum += $matrix[$i][$i];
}
echo $sum; 

3. <?php
$arr = [1, 1, 2, 2, 2, 3, 3, 1];

$bestValue = null; $bestLen = 0;
$currentValue = null; $currentLen = 0;

foreach ($arr as $value) {
    if ($value === $currentValue) {
        $currentLen++;
    } else {
        $currentValue = $value;
        $currentLen = 1;
    }
    if ($currentLen > $bestLen) {
        $bestLen = $currentLen;
        $bestValue = $currentValue;
    }
}

echo "Число $bestValue повторяется подряд $bestLen раз"; 
