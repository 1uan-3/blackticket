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
    include_once("lab2_5b.php");
    
    echo "lab4_7 co gt x=20,lab4_6 gt x=30 . Vi include_once ktr xem include co lap lai ko neu co thi khong include lai";

	if(isset($x))
		echo "</br>Giá trị của x là: $x";
	else
		echo "</br>Biến x không tồn tại";

?>
</body>
</html>