<?php
session_start();

if ($_SESSION['login'] ?? NULL){
    unset($_SESSION['login']);
    session_destroy();
}
header("location: login.php");
exit;
?>