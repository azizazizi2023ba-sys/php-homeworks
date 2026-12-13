<?php
// 1. اعداد 1 تا 20 با while
$i = 1; while ($i <= 20) { echo $i . " "; $i++; }
echo "<br>";

// 2. اعداد 20 تا 1 با for
for ($j = 20; $j >= 1; $j--) { echo $j . " "; }
echo "<br>";

// 3. اعداد زوج
for ($k = 2; $k <= 20; $k += 2) { echo $k . " "; }
echo "<br>";

// 4. اعداد فرد
for ($m = 1; $m <= 20; $m += 2) { echo $m . " "; }
echo "<br>";

// 5. مجموع 1 تا 100
$sum = 0; for ($n = 1; $n <= 100; $n++) { $sum += $n; }
echo "Sum: " . $sum;
?>