<?php

    require '../konexioa/konexioa.php';
    require '../model/erabiltzailea.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $rola = $_SESSION["user_rol"] ?? "bezeroa";
    $id   = $_SESSION["user_id"];

    $erabiltzailea = Erabiltzailea::perfila($conn, $id);
    $row           = $erabiltzailea[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfila - Ugarteburu Torlojuak</title>
    <link rel="stylesheet" href="../css/erregistroa.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../navbar/navbar.php'; ?>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-xl-6">
        <div class="card login-card">
          <div class="row g-0">

            <div class="col-md-5 login-img d-none d-md-block"></div>
            
            <div class="col-md-7 p-4">
              <h3 class="text-center mb-4 fw-bold">Perfila</h3>

            <form action="/UgarteburuTorlojuak/controller/perfilaController.php" method="POST">
                <input type="hidden" name="id"
                    value="<?php echo htmlspecialchars($row->id) ?>">
                <div class="mb-3">
                    <label for="izena" class="form-label">Izena</label>
                    <input type="text" class="form-control" id="izena" name="izena"
                        value="<?php echo htmlspecialchars($row->izena) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="abizena" class="form-label">Abizena</label>
                    <input type="text" class="form-control" id="abizena" name="abizena"
                        value="<?php echo htmlspecialchars($row->abizena) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="emaila" class="form-label">Emaila</label>
                    <input type="text" class="form-control" id="emaila" name="emaila"
                        value="<?php echo htmlspecialchars($row->emaila) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="pasahitza" class="form-label">Pasahitza</label>
                    <input type="password" class="form-control" id="pasahitza" name="pasahitza">
                    <p style="font-size: 12px;">(Aldatu ez nahi bada, hutsik utzi.)</p>
                </div>

                <button type="submit" class="btn btn-custom w-100">Eguneratu</button>
            </form>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>