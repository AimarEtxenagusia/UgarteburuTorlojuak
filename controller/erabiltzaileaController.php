<?php
require "../konexioa/konexioa.php";
require "../model/erabiltzailea.php";

session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $emaila    = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $pasahitza = $_POST["password"];

    $error_msg = Erabiltzailea::login($conn, $emaila, $pasahitza);

    if (isset($error_msg)) {
        header("Location: /UgarteburuTorlojuak/view/login.php?error=" . urlencode($error_msg));
        exit;
    }

} elseif ($_SERVER['REQUEST_METHOD'] === "GET") {
    if ($_SESSION["user_rol"] !== "admin") {
        http_response_code(403);
        exit("Ez daukazu baimenik");
    }
    $id = filter_input(INPUT_GET, "id", FILTER_SANITIZE_NUMBER_INT);

    if (Erabiltzailea::ezabatu($conn, $id)) {
        header("Location: /UgarteburuTorlojuak/view/erabiltzaileak.php");
        exit;
    }
}
