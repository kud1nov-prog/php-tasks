1. <?php
$arr = [1, 2, 2, 5, 8];

$isSorted = true;
for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] < $arr[$i - 1]) {
        $isSorted = false;
        break;
    }
}
echo $isSorted ? "Отсортирован" : "Не отсортирован";

2. <?php
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9],
];

$n = count($matrix);
$sum = 0;
for ($i = 0; $i < $n; $i++) {
    $sum += $matrix[$i][$n - 1 - $i];
}
echo $sum; 

3. <?php
$arr = [1, 3, 2, 4, 1, 5];

$isZigzag = true;
for ($i = 1; $i < count($arr) - 1; $i++) {
    $prev = $arr[$i] - $arr[$i - 1];
    $next = $arr[$i + 1] - $arr[$i];
  
    if ($prev * $next >= 0) {
        $isZigzag = false;
        break;
    }
}
echo $isZigzag ? "Зигзаг" : "Не зигзаг";

