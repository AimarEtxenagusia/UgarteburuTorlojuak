<?php
require '../konexioa/konexioa.php';
require '../model/pieza.php';
require '../model/eskaera.php';

session_start();

if (! isset($_SESSION['user_id'])) {
    header("Location: /UgarteburuTorlojuak/view/login.php?error=" . urlencode("Saioa hasi behar duzu."));
    exit;
}

$rol = $_SESSION['user_rol'] ?? 'bezeroa';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_GET['action'] ?? null;

    if ($accion === 'erosi') {
        
        $piezaren_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $kantitatea  = filter_input(INPUT_POST, 'kantitatea', FILTER_VALIDATE_INT);

        if ($piezaren_id && $kantitatea > 0) {
            $erabiltzailea = $_SESSION['user_email'];
            echo $erabiltzailea;
            $pieza    = filter_input(INPUT_POST, 'izena', FILTER_SANITIZE_STRING);
            $prezioTotala  = Pieza::kalkulatuPrezioa($conn, $piezaren_id, $kantitatea);

            if (Eskaera::erosketa($conn, $erabiltzailea, $pieza, $kantitatea, $prezioTotala)) {
                Eskaera::stockaEzabatu($conn, $piezaren_id, $kantitatea);
            }
        }

    } elseif ($accion === 'ezabatu') {
        if ($rol !== 'admin') {
            exit("No autorizado");
        }

        $ida = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($ida) {
            Pieza::ezabatuPieza($conn, $ida);
        }
    }
}

header("Location: /UgarteburuTorlojuak/view/piezak.php");
exit;
