<?php
require "konexioa/konexioa.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rola = $_SESSION['user_rol'] ?? 'bezero';
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ugarteburu Torlojuak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
</head>
<body style="background-color: linear-gradient(135deg, #e0e0e0, #f7f7f7);" class="d-flex">
    <?php require 'navbar/navbar.php'; ?>

    <section class="hero position-relative">
        <div class="hero-content text-center p-4">
            <h1>Ugarteburu Torlojuak</h1>
        </div>
        <video autoplay muted loop class="video-bg">
            <source src="video/video2.mp4" type="video/mp4">
        </video>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
