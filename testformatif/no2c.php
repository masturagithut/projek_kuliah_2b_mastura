<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
function selesaikanDeret($n) {
    $deret = array();
    $i = 1;
    $j = 9;
    
    while (count($deret) < $n) {
        $deret[] = $i;
        $deret[] = $j;
        $i++;
        $j++;
    }
    
    return $deret;
}

$n = 7; // Ganti dengan jumlah angka yang ingin Anda tampilkan
$deretHasil = selesaikanDeret($n);

foreach ($deretHasil as $angka) {
    echo $angka . " ";
}
?>

</body>
</html>