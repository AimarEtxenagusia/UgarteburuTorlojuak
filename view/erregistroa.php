<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require '../konexioa/konexioa.php';
    require '../model/erabiltzailea.php';

    $error_msg = $_SESSION['error_msg'] ?? null;

    $img_folder = '../img/erabiltzaileak/';
    $images     = array_diff(scandir($img_folder), ['.', '..']);
?>

<!DOCTYPE html>
<html lang="eu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erregistroa - Ugarteburu Torlojuak</title>
    <link rel="stylesheet" href="../css/erregistroa.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="d-flex">

    <?php include '../navbar/navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="card login-card">
                    <div class="row g-0">

                        <div class="col-md-5 login-img d-none d-md-block"></div>

                        <div class="col-md-7 p-4">
                            <h3 class="text-center mb-4 fw-bold">Sortu zure kontua</h3>

                            <?php if (isset($_GET['error'])): ?>
                                <div class="alert alert-danger text-center">
                                <?php echo htmlspecialchars($_GET['error']); ?>
                                </div>
                            <?php endif; ?>

                            <form action="../controller/erregistroaController.php" method="POST">
                                <div class="mb-3">
                                    <label for="izena" class="form-label">Izena</label>
                                    <input type="text" class="form-control" id="izena" name="izena"
                                        placeholder="Zure izena" required>
                                </div>

                                <div class="mb-3">
                                    <label for="abizena" class="form-label">Abizena</label>
                                    <input type="text" class="form-control" id="abizena" name="abizena"
                                        placeholder="Zure abizena" required>
                                </div>

                                <div class="mb-3">
                                    <label for="emaila" class="form-label">Emaila</label>
                                    <input type="email" class="form-control" id="emaila" name="emaila"
                                        placeholder="zure@email.com" required>
                                </div>

                                <div class="mb-3">
                                    <label for="pass" class="form-label">Pasahitza</label>
                                    <input type="password" class="form-control" id="pass" name="pass"
                                        placeholder="********" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label d-block">Aukeratu argazkia</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php foreach ($images as $img): ?>
                                            <input type="radio" name="argazkia" id="<?php echo $img ?>" value="<?php echo $img ?>"
                                                required>
                                            <label for="<?php echo $img ?>" class="labelImg">
                                                <img src="<?php echo $img_folder . $img ?>" alt="<?php echo $img ?>">
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-custom w-100">Erregistratu</button>
                            </form>

                            <div class="text-center mt-3">
                                <a href="login.php" class="text-muted" style="font-size: 0.9em;">Jadanik kontua baduzu?
                                    Saioa hasi hemen.</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>