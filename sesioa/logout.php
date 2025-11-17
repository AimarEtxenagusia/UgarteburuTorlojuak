<?php
    session_start();
    session_unset();
    session_destroy();

    header("Location: /UgarteburuTorlojuak/view/login.php");
    exit();
?>