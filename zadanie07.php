<?php
$podstawa = 10;
$cegly = 0;

for ($i = $podstawa; $i >= 1; $i--) {
    $cegly += $i * $i; 
}
echo "Cegły: " . $cegly;
?>