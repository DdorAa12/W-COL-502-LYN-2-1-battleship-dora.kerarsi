<?php
// function getpos(fgets){
//     print_r((fgets(STDIN)));
// }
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
            $p = 0;
            $c = $i;
            foreach ($coor as $v) {
                if ($v[0] == $i && $v[1] == $j) {
                    echo '| x ';
                    $p++;
                }
            }
            if($c - $p == $i){
                echo '|   ';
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
}
// colle(5, 3, [[1, 0], [3, 2]]);