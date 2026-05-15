<?php
echo "Pierwsza liczba: "; $a = (float)trim(fgets(STDIN));
echo "Ile wyrazów: "; $n = (int)trim(fgets(STDIN));
for ($i = 1; $i <= $n; $i++) {
    echo $a . " ";
    $a = $a * $a;
}
?>