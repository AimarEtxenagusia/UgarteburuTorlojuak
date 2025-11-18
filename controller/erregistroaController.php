<?php

require '../konexioa/konexioa.php';
require '../model/erabiltzailea.php';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $izena     = filter_input(INPUT_POST, "izena", FILTER_SANITIZE_STRING);
    $abizena   = filter_input(INPUT_POST, "abizena", FILTER_SANITIZE_STRING);
    $email     = filter_input(INPUT_POST, "emaila", FILTER_VALIDATE_EMAIL);
    $argazkia     = filter_input(INPUT_POST, "argazkia", FILTER_SANITIZE_STRING);
    $pasahitza = $_POST["pass"];
    $rol = "bezeroa";

    if (strlen($pasahitza) < 5) {
        $error_msg = "Pasahitza laburregia da. Gutxienez 5 karaktere izan behar ditu.";
    } elseif (! preg_match('/[A-Z]/', $pasahitza)) {
        $error_msg = "Pasahitzak gutxienez maiuskula bat izan behar du.";
    } elseif (! preg_match('/[a-z]/', $pasahitza)) {
        $error_msg = "Pasahitzak gutxienez minuskula bat izan behar du.";
    } elseif (! preg_match('/[0-9]/', $pasahitza)) {
        $error_msg = "Pasahitzak gutxienez zenbaki bat izan behar du.";
    } elseif (! preg_match('/[\W]/', $pasahitza)) {
        $error_msg = "Pasahitzak gutxienez karaktere berezi bat izan behar du.";
    } else {
        if (! $email) {
            header("Location: /UgarteburuTorlojuak/view/login.php?error=" . urlencode("Emaila ez da zuzena"));
            exit;
        }
        $pasahitza_hash = password_hash($pasahitza, PASSWORD_DEFAULT);

        $error_msg = Erabiltzailea::erregistratu($conn, $izena, $abizena, $email, $pasahitza_hash, $argazkia, $rol);

        if (isset($error_msg)) {
            header("Location: /UgarteburuTorlojuak/view/login.php?error=" . urlencode($error_msg));
            exit;
        }
    }

    if($error_msg !== null){
        header("Location: /UgarteburuTorlojuak/view/erregistroa.php?error=" . urlencode($error_msg));
        exit;
    }

}
