<?php
    require '../konexioa/konexioa.php';
    require '../model/materiala.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $rola = $_SESSION['user_rol'] ?? "bezeroa";

    if ($rola !== "admin" && $rola !== "langilea") {
        header("Location: /UgarteburuTorlojuak/view/login.php");
        session_destroy();
    }

    $materialak = Materiala::ikusiMaterialak($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materialak - Ugarteburu Torlojuak</title>
    <link rel="stylesheet" href="../css/card.css">
    <link rel="stylesheet" href="../css/erregistroa.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex">
    <?php
        include '../navbar/navbar.php';
    ?>


    <div class="container py-5">
        <h1 class="text-center">Materialen Kudeaketa</h1>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <div class="table-container">
            <table class="table table-striped align-middle text-center">
                <thead>
                    <tr>
                        <th>Izena</th>
                        <th>Stocka</th>
                        <th>Stock minimoa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materialak as $m): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m->izena) ?></td>
                            <td><?php echo htmlspecialchars($m->stocka) ?></td>
                            <td><?php echo htmlspecialchars($m->stock_minimoa) ?></td>
                            <td>
                                <?php if ($rol == 'admin') {?>
                                    <a href="../view/materialaEguneratu.php?id=<?php echo htmlspecialchars($m->id) ?>"
                                        class="btn btn-sm btn-outline-secondary">Eguneratu</a>

                                    <a href = "../controller/materialaController.php?action=ezabatu&id=<?php echo htmlspecialchars($m->id) ?>"
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Ziur zaude ezabatu nahi duzula?');">Ezabatu</a>
                                <?php }?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>