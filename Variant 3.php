1. <?php
$users = [
    ["name" => "Ivan", "age" => 25],
    ["name" => "Petr", "age" => 17],
    ["name" => "Olga", "age" => 30],
];

$total = 0;
foreach ($users as $user) {
    $total += $user["age"];
}
echo round($total / count($users), 2);

2. <?php
$matrix = [
    [3, 8, 1],
    [4, 12, 6],
    [7, 2, 9],
];

$max = $matrix[0][0];
foreach ($matrix as $row) {
    foreach ($row as $value) {
        if ($value > $max) {
            $max = $value;
        }
    }
}
echo $max; 

3. <?php
$arr = [1, 2, 3, 4, 5];

$last = array_pop($arr);
array_unshift($arr, $last);

print_r($arr); 

