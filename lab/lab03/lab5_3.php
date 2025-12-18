<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function tongChuSo($str) {
    $sum = 0;
    for ($i = 0; $i < strlen($str); $i++) {
        if (is_numeric($str[$i])) $sum += (int)$str[$i];
    }
    return $sum;
}

$s = "ngay15thang7nam2015";
echo "Tổng các chữ số trong chuỗi '$s' là: " . tongChuSo($s);
?>

</body>
</html>