<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/Tigger.php';

$t1 = Tigger::getInstance();
$t1->roar();
$t1->roar();
echo "Counter: " . $t1->getCounter() . "<br>";

$t2 = Tigger::getInstance();
$t2->roar();
echo "Counter: " . $t2->getCounter() . "<br>";

echo "Same instance? " . (($t1 === $t2) ? "Yes" : "No") . "<br>";

try {
    $clone = clone $t1;
} catch (Exception $e) {
    echo "Clone test: " . $e->getMessage() . "<br>";
}

try {
    $serialized = serialize($t1);
    $copy = unserialize($serialized);
} catch (Exception $e) {
    echo "Unserialize test: " . $e->getMessage() . "<br>";
}
