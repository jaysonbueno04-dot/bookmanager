<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$pageTitle = 'Inicio';
$baseUrl = '.';
$activeMenu = 'inicio';

$totalTiendas = 0;
$totalTitulos = 0;
$totalPublicadores = 0;
$errorDb = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tituloModel = new Titulo($db);

    $totalTiendas = count($tiendaModel->getAll());
    $totalTitulos = count($tituloModel->getAll());
    $totalPublicadores = count($tituloModel->getPublicadores());
} catch (Throwable $e) {
    $errorDb = $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Panel Principal</h1>
        <p class="text-muted mb-0">Resumen del inventario de libros y red de tiendas.</p>
    </div>
</div>

<?php if ($errorDb !== null): ?>
    <div class="alert alert-warning" role="alert">
        <strong>Aviso de conexión:</strong> <?= h($errorDb) ?>
    </div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Tiendas Registradas</div>
                <div class="display-6 fw-bold mt-1"><?= (int) $totalTiendas ?></div>
                <a href="views/tiendas/index.php" class="btn btn-sm btn-outline-primary mt-3">Gestionar Tiendas</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Títulos en Catálogo</div>
                <div class="display-6 fw-bold mt-1"><?= (int) $totalTitulos ?></div>
                <a href="views/titulos/index.php" class="btn btn-sm btn-outline-primary mt-3">Gestionar Títulos</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Editoriales (Publicadores)</div>
                <div class="display-6 fw-bold mt-1"><?= (int) $totalPublicadores ?></div>
                <span class="badge text-bg-secondary mt-3">Tabla: publicadores</span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>