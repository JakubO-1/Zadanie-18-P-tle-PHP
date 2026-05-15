<?php
$miesiace = 12;   
$oszczednosci = 500; 
$kapital = 0;

for ($i = 1; $i <= $miesiace; $i++) {
    $kapital += $oszczednosci;
    $kapital += $kapital * 0.08;
}
echo round($kapital, 2) . " zł";
?>
