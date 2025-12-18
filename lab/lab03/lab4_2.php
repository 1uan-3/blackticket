<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
// Bài 4.2: Tìm n nhỏ nhất sao cho 1 + 2 + ... + n > 1000
$sum = 0;
$n = 0;
while ($sum <= 1000) {
    $n++;
    $sum += $n;
}
echo "Giá trị nhỏ nhất của n là: $n (với tổng = $sum)";
?>
</body>
</html>