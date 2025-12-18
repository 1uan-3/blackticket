<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function loaiBoKhoangTrang($str) {
    $str = trim($str); // bỏ đầu và cuối
    $str = preg_replace('/\s+/', ' ', $str); // thay nhiều khoảng trắng bằng 1
    return $str;
}

$s = "  Hoc    lap   trinh    PHP  ";
echo "Chuỗi sau khi loại bỏ khoảng trắng dư: '" . loaiBoKhoangTrang($s) . "'";
?>

</body>
</html>