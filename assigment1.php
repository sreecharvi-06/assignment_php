1 <?php echo "charvi";?>


2 <?php
echo 'Hello I am John Doe' ."\n" ;
echo "  Hello I am john doe";?>



3 <?php $number=7;
echo $number 
?>



4 <?php
$p = 100; 
$t = 2;    
$r = 5;    

$si = ($p * $t * $r) / 100;
echo "Simple Interest = " . $si;
?>

5 <?php
$num = readline("Enter a number: "); 
$square = $num * $num;
echo "Square of $num is $square";
?>


6 <?php
$fname = readline("Enter first name: ");
$lname = readline("Enter last name: ");
echo "Full Name: " . $fname . " " . $lname;
?>


7 <?php
$a = 20;
$b = 3;

$quotient = ($a/$b); 
$remainder = $a % $b;

echo "Quotient = $quotient"."\n";

echo "Remainder = $remainder";
?>



8 <?php
$a = 5;
$b = 10;

// $temp = $a;
// $a = $b;
// $b = $a;

echo "after swapping: a=$b, b=$a";
?>


9 <?php
$str = "   Hello   World   ";
$newStr = str_replace(' ', '', $str);
echo $newStr;

$anotherstr="    hello     ";
$newanotherstr=trim($anotherstr);
echo $newanotherstr
?>


