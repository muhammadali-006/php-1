<?php
//first declare variables
$phoneModel = "Iphone 15";
$basePrice = 1500000;
$isImported = true;

if ($isImported){
    $tax = $basePrice * 0.20;
}else{
    $tax = 0;
}

$finalPrice = $basePrice + $tax;

echo"<h1>Your final price for $phoneModel is $finalPrice</h1>";
?>