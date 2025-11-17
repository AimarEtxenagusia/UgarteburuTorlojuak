<?php
require '../konexioa/konexioa.php';
require '../model/pieza.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rola = $_SESSION['user_rol'] ?? "bezeroa";

$piezak = Pieza::ikusiPiezak($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piezak - Ugarteburu Torlojuak</title>
    <link rel="stylesheet" href="../css/erregistroa.css">
    <link rel="stylesheet" href="../css/card.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex">
    <?php
    include '../navbar/navbar.php';
    ?>
    <div class="container my-5">
        <div class="row g-4">
            <?php foreach ($piezak as $pieza): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card card-custom">
                        <img src="../img/piezak/<?= $pieza->argazkia ?>" class="card-img-top" alt="<?= $pieza->izena ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= $pieza->izena ?></h5>
                            <p class="card-text">Stock: <?= $pieza->stocka ?></p>
                            <p class="card-text fw-bold">€ <?= number_format($pieza->prezioa, 2) ?></p>
                            <?php if ($rola === "bezeroa"): ?>
                                <form action="../controller/piezaController.php?action=erosi" method="POST"
                                    class="d-flex align-items-center gap-2">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($pieza->id) ?>">
                                    <input type="hidden" name="izena" value="<?= htmlspecialchars($pieza->izena) ?>">
                                    <input type="number" name="kantitatea" value="1" min="1" max="<?= $pieza->stocka ?>"
                                        class="form-control form-control-sm" style="width:70px;">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Erosi</button>
                                </form>

                            <?php else: ?>
                                <a href="../controller/piezaController.php?action=ezabatu&id=<?= htmlspecialchars($pieza->id) ?>"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Ziur zaude ezabatu nahi duzula?');">Ezabatu</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>