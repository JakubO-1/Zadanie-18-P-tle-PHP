<?php
$suma = 0;
$n = 10;

for ($i = 1; $i <= $n; $i++) {
    $l = rand(50, 100);
    echo $l . " ";
    $suma += $l;
}
$srednia = $suma / $n;
echo "
Suma: " . $suma;
echo "
Średnia: " . $srednia;
?>