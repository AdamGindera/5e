<?php
setcookie('informacja', 'witam na stronie', time()+10);

if(isset($_COOKIE['informacja'])){
echo "Ustawiono ciasteczko".$_COOKIE['informacja'];  
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_COOKIE['informacja'])){
    echo "Ustawiono ciasteczko".$_COOKIE['informacja'];  
    }
    ?>
</body>
</html>