<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>calcul PHP</title>
</head>
<body>

<?php

$nombre = 5;

echo "<table border='1' cellpadding='10'>";

for($i = 1; $i <= 10; $i++){

    echo "<tr>";

    echo "<td>$nombre x $i</td>";

    echo "<td>".($nombre * $i)."</td>";

    echo "</tr>";

}

echo "</table>";

?>

</body>
</html>

