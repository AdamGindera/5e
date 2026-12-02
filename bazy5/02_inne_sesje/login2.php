<?php
session_start();

$password = $_POST['password'] ?? NULL;

if ($password){
    if($password == 'admin')
      $_SESSION['rola'] = 'admin';
} else { 
      $_SESSION['rola'] = 'user';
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
    <form action="" method="post">
        <label for="password">Hasło:</label>
        <input type="password" name="password" id="password">
        <input type="submit" value="Wyslij">
    </form>
    <a href="panel2.php">tu</a>
</body>
</html>