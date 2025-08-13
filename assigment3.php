1 <?php
function printName() {
    echo "Cherry";
}

printName();
?>


2 <?php
function printEven($start, $end) {
    for ($i = $start; $i <= $end; $i++) {
        if ($i % 2 == 0) {
            echo $i . " ";
        }
    }
}

printEven(1, 20); 
?>





3 <?php
function greet($name) {
    echo "Hello $name how are you";
}

greet("charvi");
?>


4 <?php


?>


5 <?php 
$radius = 2;
$pi = 3.14;
$area = $radius*$pi*$radius;
echo "area is ".$area;
?>


6 <?php
function reverseString($str) {
    return strrev($str);
}

echo reverseString("Hello");
?>


7 <?php
function power($base, $exp) {
    return pow($base, $exp);
}

echo power(5, 4);
?>



8 <?php
function add($a, $b) {
    return $a + $b;
}

echo add(5, 7);
?>



9 <?php
function maxNumber($a, $b, $c) {
    return max($a, $b, $c);
}

echo maxNumber(12, 45, 30);
?>
