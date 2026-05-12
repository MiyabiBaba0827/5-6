<?php
for ($year = 1980; $year <= 2080; $year++) {

    if ($year % 400 == 0 || ($year % 4 == 0 && $year % 100 != 0)) {
        echo $year . "はうるう年です。\n";
    } else {
        echo $year . "\n";
    }

}
?>
