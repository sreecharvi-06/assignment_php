1 <?php
$number = 7; 

if ($number % 2 == 0) {
    echo "$number is Even";
} else {
    echo "$number is Odd";
}
?>


2 <?php
$ch = 'e';
$ch = strtolower($ch);

if($ch == 'a' || $ch == 'e' || $ch == 'i' || $ch == 'o' || $ch == 'u'){
    echo "Vowel";
}else{
    echo "Consonant";
}
?>




3 <?php
$number = -3;

if ($number > 0) {
    echo "$number is Positive";
} elseif ($number < 0) {
    echo "$number is Negative";
} else {
    echo "The number is Zero";
}
?>


4 <?php
for($i=1; $i<=100; $i++){
    echo "Cherry \n";
}
?>


5 <?php
$n = 10;
$sum = 0;
for($i=1; $i<=$n; $i++){
    $sum += $i;
}
echo $sum;
?>

6 <?php
for($i=1; $i<=10; $i++){
    echo "5 x $i = ".(5*$i)."\n";
}
?>

7 <?php
for($n=1; $n<=9; $n++){
    for($i=1; $i<=10; $i++){
        echo "$n x $i = ".($n*$i)."\n";
    }
    echo "\n";
}
?>



8 <?php
$num1 = 12; 
$num2 = 4; 

echo "Addition: " . ($num1 + $num2) . "\n";
echo "Subtraction: " . ($num1 - $num2) . "\n";
echo "Multiplication: " . ($num1 * $num2) . "\n";

if ($num2 != 0) {
    echo "Division: " . ($num1 / $num2);
} else {
    echo "Division: Cannot divide by zero";
}
?>



9 <?php
for($i=1; $i<=100; $i++){
    if($i == 41) continue;
    echo $i."\n";
}
?>







