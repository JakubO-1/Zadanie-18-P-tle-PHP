<?php
$a1 = 5; $d = 10; $n = 100;
$suma = 0; $a = $a1;
for ($i = 1; $i <= $n; $i++) {
    $suma += $a;
    $a += $d;
}
echo "Suma: " . $suma;
?>