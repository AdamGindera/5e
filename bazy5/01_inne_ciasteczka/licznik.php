<?php
// if(!isset($_COOKIE['licznik'])){
//     $licznik = 1;
//     setcookie('licznik', $licznik, time()+15);
// } else {
//     $licznik = $_COOKIE['licznik'] + 1;
//     setcookie('licznik', $licznik, time()+15);
// }

$licznik = $_COOKIE['licznik'] ?? 0;
$licznik++;

setcookie('licznik', $licznik, time()+15);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3><?php
         echo "Stronę odwiedzono: $licznik" ?></h3>
</body>
</html>