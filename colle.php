<?php

function colle($row, $col)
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
// colle(0, 0);