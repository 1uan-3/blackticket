<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
	require("lab2_5a.php");
    require("lab2_5b.php");
    require_once("lab2_5b.php");
    
    echo "gt lab4_7 va lab4_7b khong thay doi";

	if(isset($x))
		echo "</br>Giá trị của x là: $x";
	else
		echo "</br>Biến x không tồn tại";

?>
</body>
</html>