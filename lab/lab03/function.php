<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
// Định nghĩa các hàm cần dùng

function BCC($n, $colorHead = "lightblue", $color1 = "white", $color2 = "lightyellow") {
    $html = "<table border='1' cellspacing='0' cellpadding='5'>";
    $html .= "<tr style='background-color:$colorHead'><th colspan='2'>Bảng cửu chương $n</th></tr>";

    for ($i = 1; $i <= 10; $i++) {
        $color = ($i % 2 == 0) ? $color2 : $color1;
        $html .= "<tr style='background-color:$color'>";
        $html .= "<td>$n x $i</td><td>" . ($n * $i) . "</td>";
        $html .= "</tr>";
    }
    $html .= "</table>";
    return $html; // Trả về chuỗi HTML thay vì echo
}

function BanCo($size = 8) {
    $html = "<table border='1' cellspacing='0'>";
    for ($i = 0; $i < $size; $i++) {
        $html .= "<tr>";
        for ($j = 0; $j < $size; $j++) {
            $color = (($i + $j) % 2 == 0) ? "white" : "black";
            $html .= "<td style='width:30px;height:30px;background-color:$color'></td>";
        }
        $html .= "</tr>";
    }
    $html .= "</table>";
    return $html;
}
?>

</body>
</html>