<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
// Bài 4.1: Tính tổng các số chẵn từ 2 đến 100
$sum = 0;
for ($i = 2; $i <= 100; $i +=2) {
    $sum += $i; // Cộng dồn các số chẵn
}
echo "Tổng các số chẵn từ 2 đến 100 là: $sum";
?>
</body>
</html>