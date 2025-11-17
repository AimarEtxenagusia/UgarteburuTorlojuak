<?php

    require '../konexioa/konexioa.php';
    require '../model/materiala.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $rola = $_SESSION['user_rol'] ?? 'bezeroa';

    if ($rola !== "admin" && $rola !== "langilea") {
        header("Location: /UgarteburuTorlojuak/view/login.php");
        session_destroy();
    }

    $materialarenIda = $_GET["id"];

    $materiala = Materiala::ikusiMateriala($conn, $materialarenIda);
    $row       = $materiala[0] ?? null;
?>

<!DOCTYPE html>
<html lang="eu">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materiala Eguneratu - Ugarteburu Torlojuak</title>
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
              <h3 class="text-center mb-4 fw-bold">Materiala Eguneratu</h3>
              <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center">
                  <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
              <?php endif; ?>

              <form action="/UgarteburuTorlojuak/controller/materialaController.php" method="POST">
                    <input type="hidden" name="id"
                        value="<?php echo htmlspecialchars($row->id) ?>">
                <div class="mb-3">
                    <label for="izena" class="form-label">Izena</label>
                    <input type="text" class="form-control" id="izena" name="izena"
                        value="<?php echo htmlspecialchars($row->izena) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="stocka" class="form-label">Stocka</label>
                    <input type="number" class="form-control" id="stocka" name="stocka"
                        value="<?php echo htmlspecialchars($row->stocka) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="stock_minimoa" class="form-label">Stock Minimoa</label>
                    <input type="number" class="form-control" id="stock_minimoa" name="stock_minimoa"
                        value="<?php echo htmlspecialchars($row->stock_minimoa) ?>" required>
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