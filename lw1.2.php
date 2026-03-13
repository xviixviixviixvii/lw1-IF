<?php
$num = 123321;

$numStr = (string)$num;

$firstThreeDigits = substr($numStr, 0, 3);
$firstArray = str_split($firstThreeDigits);

$lastThreeDigits = substr($numStr, -3);
$lastArray = str_split($lastThreeDigits);

$sumFirst = 0;
foreach ($firstArray as $digit) {
    $sumFirst += (int)$digit;
}

$sumLast = 0;
foreach ($lastArray as $digit) {
    $sumLast += (int)$digit;
}

if ($sumFirst === $sumLast) {
    echo "Суммы первых и последних трёх цифр равны. Сумма: $sumFirst";
} else {
    echo "Суммы не равны. Сумма первых трёх цифр: $sumFirst, сумма последних трёх цифр: $sumLast";
}