<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Eliminar Tienda';
$baseUrl = '../..';
$activeMenu = 'tiendas';

$errorMsg = null;
$id = trim((string) ($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
$tienda = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($tiendaModel->delete($id)) {
            header('Location: index.php?msg=eliminado');
            exit;
        }
        $errorMsg = 'No se pudo eliminar la tienda.';
    }

    $tienda = $tiendaModel->getById($id);
    if ($tienda === null && $errorMsg === null) {
        $errorMsg = 'Tienda no encontrada.';
    }
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Eliminar Tienda</h1>
        <p class="text-muted mb-0">Confirma si deseas eliminar este registro.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger" role="alert"><?= h($errorMsg) ?></div>
<?php endif; ?>

<?php if ($tienda !== null): ?>
<div class="card border-danger shadow-sm">
    <div class="card-body">
        <p class="fs-5">
            ¿Estás seguro de que deseas eliminar la tienda
            <strong><?= h((string) $tienda['nombre_tienda']) ?></strong>
            (ID: <code><?= h((string) $tienda['id_tienda']) ?></code>)?
        </p>
        <p class="text-muted small">
            Ubicación: <?= h((string) $tienda['direcc_tienda']) ?>, <?= h((string) $tienda['ciudad']) ?>
        </p>
        <form method="POST" action="eliminar.php?id=<?= urlencode((string) $tienda['id_tienda']) ?>">
            <input type="hidden" name="id_tienda" value="<?= h((string) $tienda['id_tienda']) ?>">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>Sí, Eliminar
            </button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>