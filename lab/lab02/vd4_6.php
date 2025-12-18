<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
	include("lab2_5a.php");
    include("lab2_5b.php");
    include("lab2_5b.php");
    
    echo "x cua lab2_5a =10,lab2_5b la x+=10,lab2_5b la x+=10 => x=10+10+10=30";
	if(isset($x))
		echo "</br>Giá trị của x là: $x";
	else
		echo "</br>Biến x không tồn tại";

?>
</body>
</html>