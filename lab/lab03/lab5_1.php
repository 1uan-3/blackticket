<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function isPrime($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

$n = 10; // số lượng số nguyên tố muốn in
$count = 0;
$number = 2;

echo "10 số nguyên tố đầu tiên là: <br>";
while ($count < $n) {
    if (isPrime($number)) {
        echo $number . " ";
        $count++;
    }
    $number++;
}
?>

</body>
</html>