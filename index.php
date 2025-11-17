<?php
echo "<table style='border:1px solid black; border-collapse: separate; border-spacing: 3px; font-size:18px;'>";

echo "<tr>";
echo "<th style='background:#00FF00; border:1px solid black;'>bilangan</th>";

for ($i = 1; $i <= 10; $i++) {
    echo "<th style='background:#00FF00; border:1px solid black;'>$i</th>";
}
echo "</tr>";

for ($i = 1; $i <= 10; $i++) {

    echo "<tr>";

    echo "<td style='background:#00FF00; border:1px solid black;'>$i</td>";

    for ($j = 1; $j <= 10; $j++) {

        $nilai = $i * $j;

        if ($nilai % 2 == 0) {
            $warna = "#00FFFF";
        } else {
            $warna = "#FFFF00";
        }

        echo "<td style='background:$warna; border:1px solid black;'>$nilai</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>