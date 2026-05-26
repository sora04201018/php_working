<?php

$a = true;
$b = false;
$c = 'RUNTEQ';

echo var_export($a && $b) . PHP_EOL;
echo var_export($a || $b) . PHP_EOL;
echo var_export(!$a) . PHP_EOL;
echo var_export(!$b) . PHP_EOL;
echo var_export($b || $c) . PHP_EOL;
echo var_export($b && $c) . PHP_EOL;

