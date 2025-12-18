<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function tongSoTrongChuoi($str) {
    preg_match_all('/\d+/', $str, $matches);
    $sum = array_sum($matches[0]);
    return $sum;
}

$s = "ngay15thang7nam2015";
echo "Tổng các số trong chuỗi '$s' là: " . tongSoTrongChuoi($s);
?>

</body>
</html>