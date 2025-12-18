<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$a = 10;  // Thay đổi giá trị tùy ý
$b = 3;   // Thay đổi giá trị tùy ý

// Phần nguyên của phép chia
$quotient = intdiv($a, $b);  

// Phần dư của phép chia
$remainder = $a % $b;

echo "Phần nguyên của $a / $b là: $quotient<br>";
echo "Phần dư của $a / $b là: $remainder";
?>

</body>
</html>