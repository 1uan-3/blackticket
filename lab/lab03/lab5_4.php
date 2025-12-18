<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function hinhChuNhatRong($d, $r) {
    for ($i = 1; $i <= $r; $i++) {
        for ($j = 1; $j <= $d; $j++) {
            if ($i == 1 || $i == $r || $j == 1 || $j == $d)
                echo "* ";
            else
                echo "&nbsp;&nbsp;&nbsp"; // khoảng trắng HTML
        }
        echo "<br>";
    }
}



hinhChuNhatRong(30, 10);
?>

</body>
</html>