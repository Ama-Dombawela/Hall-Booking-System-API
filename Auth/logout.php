<?php

session_start();
unset($_SESSION['jwt'], $_SESSION['jwt_token'], $_SESSION['userId'], $_SESSION['username']);
session_destroy();
header('Location: login.php');
exit();

?>