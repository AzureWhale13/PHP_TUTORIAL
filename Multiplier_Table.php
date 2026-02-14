<?php
echo "<table border='1' cellpadding='5' cellspacing='0'>";

for ($row = 1; $row <= 10; $row++) {

    $color = ($row % 2 == 0) ? "#f2f2f2" : "#ffffff";
    echo "<tr style='background-color:$color'>";

    for ($col = 1; $col <= 10; $col++) {
        echo "<td>" . ($row * $col) . "</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>