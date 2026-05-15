<?php
do {
    echo "Podaj a: "; $a = (float)trim(fgets(STDIN));
    echo "Podaj b: "; $b = (float)trim(fgets(STDIN));
    $suma = $a + $b;
    echo "Suma: " . $suma . "\n";
} while ($suma != 0);
?>