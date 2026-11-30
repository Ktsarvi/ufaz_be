<?php
$found = 0;

for ($a = 1; $a <= 9; $a++) {
    for ($b = 1; $b <= 9; $b++) {
        for ($c = 1; $c <= 9; $c++) {
            $number = $a * 100 + $b * 10 + $c;
            $sumOfCubes = $a * $a * $a + $b * $b * $b + $c * $c * $c;

            if ($number === $sumOfCubes) {
                echo "Solution: $number\n";
                $found++;
            }
        }
    }
}

if ($found === 0) {
    echo "No solutions found.\n";
}
