<?php

function colle($row, $col, $coor)
{
    for ($j = 0; $j < $col; $j++) {
        for ($i = 0; $i < $row; $i++) {
            if ($i == 0) {
                echo '+';
            }
            echo '---+';
        }
        echo PHP_EOL;
        for ($i = 0; $i <= $row; $i++) {
            echo '|';
            if ((array_key_exists($i, $coor)) && $coor[$i][0] == $i && $coor[$i][1] == $j) {
                echo ' x ';
            } else {
                echo '   ';
            }
        }
        echo PHP_EOL;
    }
    for ($i = 0; $i < $row; $i++) {
        if ($i == 0) {
            echo '+';
        }
        echo '---+';

    }
    print_r($coor[1][0]);
}
colle(5, 3, [[0, 0], [3, 2]]);