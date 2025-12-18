<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function isPalindrome($str) {
    $str = strtolower(str_replace(' ', '', $str)); // Bỏ khoảng trắng, không phân biệt hoa thường
    return $str == strrev($str);
}

$chuoi = "abcba";
if (isPalindrome($chuoi))
    echo "$chuoi là chuỗi đối xứng";
else
    echo "$chuoi không phải chuỗi đối xứng";
?>

</body>
</html>