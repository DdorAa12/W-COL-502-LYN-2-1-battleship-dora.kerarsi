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
           
            foreach ($coor as $v) {
                if ($v[0] == $i && $v[1] == $j) {
                    echo '| x ';
                }
            }
            echo '|   ';


        }
        echo PHP_EOL;

    }
    for ($i = 0; $i < $row; $i++) {
        if ($i == 0) {
            echo '+';
        }
        echo '---+';
    }
}
// colle(5, 3, [[0, 0], [3, 2]]);