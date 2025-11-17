<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_izena']) || !isset($_SESSION['user_argazkia']) || !isset($_SESSION['user_abizena']) || !isset($_SESSION['user_email']) || !isset($_SESSION['user_pasahitza']) || !isset($_SESSION['user_rol'])) {
    session_destroy();
    header('Location: /UgarteburuTorlojuak/index.php');
    exit;
}
?>
