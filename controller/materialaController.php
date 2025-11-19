<?php
require '../konexioa/konexioa.php';
require '../model/materiala.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $materialarenIda = $_GET["id"];
    if (Materiala::ezabatu($conn, $materialarenIda)) {
        header("Location: /UgarteburuTorlojuak/view/materialak.php");
        exit;
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id            = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $izena         = filter_input(INPUT_POST, "izena", FILTER_SANITIZE_STRING);
    $stocka        = filter_input(INPUT_POST, "stocka", FILTER_SANITIZE_STRING);
    $stock_minimoa = filter_input(INPUT_POST, "stock_minimoa", FILTER_SANITIZE_STRING);

    if ($stocka >= $stock_minimoa) {
        if (Materiala::eguneratu($conn, $id, $izena, $stocka, $stock_minimoa)) {
            header("Location: /UgarteburuTorlojuak/view/materialak.php");
            exit;
        }
    }else{
        $error = "Ez da eguneratu. Stock minimoa baino stock gehiago izan behar du.";
        header("Location: /UgarteburuTorlojuak/view/materialak.php?error=" . urlencode($error));
        exit;
    }

}
