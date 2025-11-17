<?php
require '../konexioa/konexioa.php';
require '../model/erabiltzailea.php';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id        = filter_input(INPUT_POST, "id", FILTER_SANITIZE_NUMBER_INT);
    $izena     = filter_input(INPUT_POST, "izena", FILTER_SANITIZE_STRING);
    $abizena   = filter_input(INPUT_POST, "abizena", FILTER_SANITIZE_STRING);
    $emaila   = filter_input(INPUT_POST, "emaila", FILTER_SANITIZE_EMAIL);
    $pasahitza = $_POST["pasahitza"];

    if ($pasahitza === "") {
        Erabiltzailea::aldatuPerfilaPasahitzGabe($conn, $id, $izena, $abizena, $emaila);
        header("Location: /UgarteburuTorlojuak");
        exit;
    } else  {
        Erabiltzailea::aldatuPerfila($conn, $id, $izena, $abizena, $emaila, $pasahitza);
        header("Location: /UgarteburuTorlojuak/sesioa/logout.php");
        session_destroy();
        exit;
    }

}
