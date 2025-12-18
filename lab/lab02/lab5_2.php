<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$a = 10.5;  // Thay đổi giá trị tùy ý

if (is_int($a)) {
    echo "$a là số nguyên.";
} elseif (is_float($a)) {
    echo "$a là số thực.";
} else {
    echo "$a không phải là số nguyên hay số thực.";
}
?>

</body>
</html>