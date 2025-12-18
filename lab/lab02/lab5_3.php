<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
// Giả sử a, b, c đã có giá trị
$a = 1;
$b = -3;
$c = 2;

$delta = $b * $b - 4 * $a * $c;  // Tính delta

if ($delta < 0) {
    echo "Phương trình vô nghiệm.";
} elseif ($delta == 0) {
    $x = -$b / (2 * $a);  // Nghiệm kép
    echo "Phương trình có nghiệm kép: x = $x";
} else {
    $x1 = (-$b + sqrt($delta)) / (2 * $a);  // Nghiệm 1
    $x2 = (-$b - sqrt($delta)) / (2 * $a);  // Nghiệm 2
    echo "Phương trình có 2 nghiệm phân biệt: x1 = $x1 và x2 = $x2";
}
?>

</body>
</html>