<?php
$num = 15;
if ($num % 3 === 0) {
    echo "$num делится на 3\n";
} else {
    echo "$num не делится на 3\n";
}

if ($num % 5 === 0) {
    echo "$num делится на 5\n";
} else {
    echo "$num не делится на 5\n";
}

if ($num % 3 === 0 && $num % 5 === 0) {
    echo "$num делится одновременно на 3 и на 5";
} else {
    echo "$num не делится одновременно на 3 и на 5";
}