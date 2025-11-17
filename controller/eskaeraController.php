<?php

require '../konexioa/konexioa.php';
require '../model/eskaera.php';

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    
    if(Eskaera::ezabatu($conn, $id)){
        header("Location: /UgarteburuTorlojuak/view/eskaerak.php");
        exit;
    }
}
    
?>