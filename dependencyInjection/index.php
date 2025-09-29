<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/Wallet.php';
//var_dump(class_exists('Wallet'));
require __DIR__ . '/HouseKeys.php';
//var_dump(class_exists('HouseKeys'));
require __DIR__ . '/CarKeys.php';
//var_dump(class_exists('CarKeys'));
require __DIR__ . '/TransportCard.php';
//var_dump(class_exists('TransportCard'));
require __DIR__ . '/Smartphone.php';
//var_dump(class_exists('Smartphone'));
require __DIR__ . '/Human.php';
//var_dump(class_exists('Human'));
require __DIR__ . '/MotorbikeKeys.php';
//var_dump(class_exists('MotorbikeKeys'));

$person1 = new Human(new Wallet(), new HouseKeys(), new CarKeys(), new Smartphone());
$person2 = new Human(new Wallet(), new HouseKeys(), new MotorbikeKeys(), new Smartphone());
$person3 = new Human(new Wallet(), new HouseKeys(), new TransportCard(), new Smartphone());


$person1->leaveHome();
$person2->leaveHome();
$person3->leaveHome();
