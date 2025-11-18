<?php

require '../konexioa/konexioa.php';
require '../model/eskaera.php';
require '../model/pieza.php';

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $pieza     = filter_input(INPUT_GET, "pieza", FILTER_SANITIZE_STRING);
    $kantitatea = filter_input(INPUT_GET, 'kantitatea', FILTER_VALIDATE_INT);
    
    if(Eskaera::ezabatu($conn, $id)){
        $pieza_id = Pieza::identifikatuPieza($conn, $pieza);
        Eskaera::itzuliStockera($conn, $pieza_id, $pieza, $kantitatea);
        header("Location: /UgarteburuTorlojuak/view/eskaerak.php");
        exit;
    }
}
    
?>