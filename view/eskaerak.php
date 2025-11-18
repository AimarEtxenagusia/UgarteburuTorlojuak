<?php
    require '../konexioa/konexioa.php';
    require '../model/eskaera.php';
    require '../model/erabiltzailea.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $rola = $_SESSION["user_rol"] ?? "bezeroa";

    if ($rola !== "admin" && $rola !== "langilea") {
        header("Location: /UgarteburuTorlojuak/view/login.php");
        session_destroy();
    }

    $eskaerak = Eskaera::ikusiEskaerak($conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eskaerak - Ugarteburu Torlojuak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex">
    <?php
        include '../navbar/navbar.php';
    ?>
    <div class="container py-5">

            <tbody>
                <?php if (empty($eskaerak)): ?>
                    <h1 class="text-center">EZ DAGO ESKAERARIK</h1>
                <?php else: ?>
                    <h1 class="text-center">Eskaeren kudeaketa</h1>
                    <table class="table table-striped align-middle text-center">
                        <thead>
                            <tr>
                                <th>Bezeroa</th>
                                <th>Pieza</th>
                                <th>Kantitatea</th>
                                <th>Prezio totala</th>
                                <th>Ekintzak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eskaerak as $eskaera): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($eskaera->erabiltzailea) ?></td>
                                    <td><?php echo htmlspecialchars($eskaera->pieza) ?></td>
                                    <td><?php echo htmlspecialchars($eskaera->kantitatea) ?></td>
                                    <td><?php echo htmlspecialchars($eskaera->prezioTotala) ?> €</td>
                                    <td>
                                        <?php if ($rola == 'admin'): ?>
                                            <a href="../controller/eskaeraController.php?id=<?php echo htmlspecialchars($eskaera->id) ?>&pieza=<?php echo htmlspecialchars($eskaera->pieza) ?>&kantitatea=<?php echo htmlspecialchars($eskaera->kantitatea) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Ziur zaude ezabatu nahi duzula?');">Ezabatu</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

            </tbody>
        </table>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>