<?php
$x = 20; $y = 8; $z = 1;
$cegly = 0; $rzad = $x;
for ($i = 1; $i <= $y; $i++) {
    if ($rzad <= 0) break;
    $cegly += $rzad;
    $rzad -= $z;
}
echo "Cegły: " . $cegly;
?>