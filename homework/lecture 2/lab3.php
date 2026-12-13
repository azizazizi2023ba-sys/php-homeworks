<?php
$students = ["Ali", "Sara", "Reza", "Maryam", "Hassan"];
echo "<ul>";
$count = 1;
foreach ($students as $student) {
    echo "<li>$count. $student</li>";
    $count++;
}
echo "</ul>";
echo "Total students: " . count($students);
?>