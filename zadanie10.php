<?php
do {
    echo "Podaj a: "; $a = (float)trim(fgets(STDIN));
    echo "Podaj b: "; $b = (float)trim(fgets(STDIN));
    echo "Działanie (+,-,*,/): ";
    $op = trim(fgets(STDIN));

    switch ($op) {
        case '+': echo $a + $b; break;
        case '-': echo $a - $b; break;
        case '*': echo $a * $b; break;
        case '/': echo $b != 0 ? $a / $b : "Błąd"; break;
    }
    echo "
Kontynuować? (t/n): ";
    $odp = trim(fgets(STDIN));
} while ($odp === 't');
?>
