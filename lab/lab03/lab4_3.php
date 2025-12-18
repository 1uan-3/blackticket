<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<body>
<?php
// Kết hợp hàm và vòng lặp (dùng do...while)
function kiemtranguyento($x) // Kiểm tra 1 số có nguyên tố hay không
{
    if ($x < 2)
        return false;
    if ($x == 2)
        return true;

    $i = 2; // khởi tạo biến đếm

    // dùng do...while thay cho for
    do {
        if ($x % $i == 0)
            return false;
        $i++;
    } while ($i <= sqrt($x));

    return true;
}

if (kiemtranguyento(12))
    echo "là số nguyên tố";
else
    echo "không phải số nguyên tố";
?>
</body>


</body>
</html>