<?php
$login = $_POST['login'] ?? NULL;
$password = $_POST['password'] ?? NULL;

if ($login && $password){
    if ($login == 'Ania' && $password == 'qwerty'){
        $role = "admin";
    } else {
        $role = "user";
    }
    setcookie('role', $role, time()+15);
    setcookie('login', $login, time()+15);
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
        <label for="">Login:</label>
        <input type="text" name="login" id="login"><br>
        <label for="">Hasło:</label>
        <input type="password" name="password" id="password"><br>
        <input type="submit" value="zaloguj">
    </form>
    <?php
    if ($login && $password){
        echo "Zapisano. twoja rola: $role";
    }
    ?>
</body>
</html>