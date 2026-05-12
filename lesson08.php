<?php
$arr = [99, 3, 12, 45, 60, 100, 31, 7, 28];

for ($i = 0; $i < count($arr); $i++) {
    for ($j = $i +1; $j < count($arr); $j++) {

        if ($arr[$i] > $arr[$j]) {
            $tmp = $arr[$i];
            $arr[$i] = $arr[$j];
            $arr[$j] = $tmp;
        }
    }
}

echo implode(",", $arr);

?>