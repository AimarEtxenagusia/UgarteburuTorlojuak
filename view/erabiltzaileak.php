<?php
    require '../konexioa/konexioa.php';
    require '../model/erabiltzailea.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $rola = $_SESSION["user_rol"] ?? "bezeroa";

    if ($rola !== "admin" && $rola !== "langilea") {
        header("Location: /UgarteburuTorlojuak/view/login.php");
        session_destroy();
    }

    $erabiltzaileak = Erabiltzailea::ikusiErabiltzaileak($conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erabiltzaileak - Ugarteburu Torlojuak</title>
    <link rel="stylesheet" href="../css/erregistroa.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex">
    <?php
        include '../navbar/navbar.php';
    ?>
    <div class="container py-5">
        <h1 class="text-center">Erabiltzaileen kudeaketa</h1>

        <div class="table-container">
            <table class="table table-striped align-middle text-center">
                <thead>
                    <tr>
                        <th>Izena</th>
                        <th>Abizena</th>
                        <th>Emaila</th>
                        <th>Pasahitza</th>
                        <th>Argazkia</th>
                        <th>Rola</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($erabiltzaileak as $erabiltzailea): ?>
                        <?php if ($erabiltzailea->rol !== "admin"): ?>
                        <tr>

                            <td><?php echo htmlspecialchars($erabiltzailea->izena) ?></td>
                            <td><?php echo htmlspecialchars($erabiltzailea->abizena) ?></td>
                            <td><?php echo htmlspecialchars($erabiltzailea->emaila) ?></td>
                            <td>*************</td>
                            <td><img src="/UgarteburuTorlojuak/img/erabiltzaileak/<?php echo $erabiltzailea->argazkia ?>" alt="Perfil"
                                width="40" height="40" class="rounded-circle me-2"></td>
                            <td><?php echo htmlspecialchars($erabiltzailea->argazkia) ?></td>
                            <td><?php echo htmlspecialchars($erabiltzailea->rol) ?></td>
                            <td>
                                <?php if ($rol == 'admin') {?>
                                    <a href = "../controller/erabiltzaileaController.php?id=<?php echo htmlspecialchars($erabiltzailea->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Ziur zaude ezabatu nahi duzula?');">Ezabatu</a>
                                <?php }?>
                            </td>
                        </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>