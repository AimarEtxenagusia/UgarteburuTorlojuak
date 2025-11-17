<?php

    require '../konexioa/konexioa.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $rola = $_SESSION['user_rol'] ?? 'bezeroa';

?>

<!DOCTYPE html>
<html lang="eu">  

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saioa Hasi - Ugarteburu Torlojuak</title>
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
              <h3 class="text-center mb-4 fw-bold">Sartu zure kontuan</h3>
              <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center">
                  <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
              <?php endif; ?>

              <form action="/UgarteburuTorlojuak/controller/erabiltzaileaController.php" method="POST">
                <div class="mb-3">
                  <label for="email" class="form-label">Emaila</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="zure@email.com"
                    required>
                </div>

                <div class="mb-3">
                  <label for="password" class="form-label">Pasahitza</label>
                  <input type="password" class="form-control" id="password" name="password" placeholder="********"
                    required>
                </div>

                <button type="submit" class="btn btn-custom w-100">Saioa hasi</button>
              </form>

              <div class="text-center mt-3">
                <a href="erregistroa.php" class="text-muted" style="font-size: 0.9em;">Ez duzu konturik? Sortu bat
                  hemen.</a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>