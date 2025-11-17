<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $rol      = $_SESSION['user_rol'] ?? null;
    $izena    = $_SESSION['user_izena'] ?? null;
    $argazkia = $_SESSION['user_argazkia'] ?? null;
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-bg-dark vh-100" style="width: 250px; position: fixed;">
    <a href="/UgarteburuTorlojuak" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src="/UgarteburuTorlojuak/img/UgarteburuTorlojuakClaro.png" alt="Logo" height="70" class="me-2">
        <span class="fs-5 fw-bold"></span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li>
            <a href="/UgarteburuTorlojuak" class="nav-link text-white">
                <i class="bi bi-gear me-2"></i> Hasiera
            </a>
        </li>

        <?php if ($rol == 'admin' || $rol == 'langilea') {?>
            <li class="nav-item">
                <a href="/UgarteburuTorlojuak/view/materialak.php" class="nav-link text-white">
                    <i class="bi bi-box-seam me-2"></i> Materialak
                </a>
            </li>
        <?php }?>

        <li>
            <a href="/UgarteburuTorlojuak/view/piezak.php" class="nav-link text-white">
                <i class="bi bi-gear me-2"></i> Piezak
            </a>
        </li>

        <?php if ($rol == 'admin' || $rol == 'langilea') {?>
            <li>
                <a href="/UgarteburuTorlojuak/view/eskaerak.php" class="nav-link text-white">
                    <i class="bi bi-cart-check me-2"></i> Eskaerak
                </a>
            </li>
        <?php }?>

        <?php if ($rol == 'admin') {?>
            <li>
                <a href="/UgarteburuTorlojuak/view/erabiltzaileak.php" class="nav-link text-white">
                    <i class="bi bi-people me-2"></i> Erabiltzaileak
                </a>
            </li>
        <?php }?>
    </ul>

    <hr>

    <?php if (isset($rol)): ?>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                data-bs-toggle="dropdown" aria-expanded="false">
                <?php if ($argazkia): ?>
                    <img src="/UgarteburuTorlojuak/img/erabiltzaileak/<?php echo $argazkia ?>" alt="Perfil"
                        width="40" height="40" class="rounded-circle me-2">
                <?php endif; ?>
                <strong><?php echo htmlspecialchars($izena) ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="/UgarteburuTorlojuak/view/perfila.php">Perfila</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="/UgarteburuTorlojuak/sesioa/logout.php">Saioa Itxi</a></li>
            </ul>
        </div>
    <?php else: ?>
        <a href="/UgarteburuTorlojuak/view/login.php" class="btn btn-outline-light w-100">Saioa Hasi

        </a>
    <?php endif; ?>
</div>

<!-- Para que el contenido principal no quede tapado -->
<div style="margin-left: 250px;"></div>
