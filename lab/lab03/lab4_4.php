<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
include 'function.php'; // Load các hàm từ file function.php

// Gọi hàm in bảng cửu chương
echo BCC(5, "lightgreen", "white", "lightgray");

// Gọi hàm in bàn cờ
echo "<br><br>" . BanCo(8);
?>


</body>
</html>