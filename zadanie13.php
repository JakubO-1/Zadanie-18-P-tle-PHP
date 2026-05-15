<?php
echo "Podaj n: ";
$n = (int)trim(fgets(STDIN));
$silnia = 1;

for ($i = 2; $i <= $n; $i++) {
    $silnia *= $i;
}
echo $n . "! = " . $silnia;
?>