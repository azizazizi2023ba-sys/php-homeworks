<?php
$num = 5;
echo "<table border='1'>";
echo "<tr><th>Operation</th><th>Result</th></tr>";
for ($i = 1; $i <= 10; $i++) {
    echo "<tr><td>{$num} x {$i}</td><td>" . ($num * $i) . "</td></tr>";
}
echo "</table>";
?>