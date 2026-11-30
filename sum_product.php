<?php
$n = 4;
$sum = 0;
$product = 1;

for ($i = 1; $i <= $n; $i++) {
    $sum += $i;
    $product *= $i;
}

echo "Sum = $sum\n";
echo "Product = $product\n";
