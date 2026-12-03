<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Editar Tienda';
$baseUrl = '../..';
$activeMenu = 'tiendas';

$errorMsg = null;
$id = trim((string) ($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
$tienda = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($tiendaModel->update($id, $_POST)) {
            header('Location: index.php?msg=actualizado');
            exit;
        }
        $errorMsg = 'No se pudo actualizar la tienda.';
    }

    $tienda = $tiendaModel->getById($id);
    if ($tienda === null && $errorMsg === null) {
        $errorMsg = 'Tienda no encontrada.';
    }
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
    if ($id !== '' && $tienda === null) {
        try {
            $tienda = (new Tienda((new Database())->getConnection()))->getById($id);
        } catch (Throwable) {
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Editar Tienda</h1>
        <p class="text-muted mb-0">Modifica los datos de la tienda seleccionada.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger" role="alert"><?= h($errorMsg) ?></div>
<?php endif; ?>

<?php if ($tienda !== null): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="editar.php?id=<?= urlencode((string) $tienda['id_tienda']) ?>" class="row g-3">
            <input type="hidden" name="id_tienda" value="<?= h((string) $tienda['id_tienda']) ?>">
            <div class="col-md-3">
                <label class="form-label">ID Tienda</label>
                <input type="text" class="form-control" value="<?= h((string) $tienda['id_tienda']) ?>" disabled>
            </div>
            <div class="col-md-5">
                <label for="nombre_tienda" class="form-label">Nombre de la Tienda *</label>
                <input type="text" id="nombre_tienda" name="nombre_tienda" maxlength="40" required
                       class="form-control" value="<?= h((string) ($_POST['nombre_tienda'] ?? $tienda['nombre_tienda'])) ?>">
            </div>
            <div class="col-md-4">
                <label for="terminos" class="form-label">Términos (máx. 6)</label>
                <input type="text" id="terminos" name="terminos" maxlength="6"
                       class="form-control" value="<?= h((string) ($_POST['terminos'] ?? $tienda['terminos'])) ?>">
            </div>
            <div class="col-md-6">
                <label for="direcc_tienda" class="form-label">Dirección *</label>
                <input type="text" id="direcc_tienda" name="direcc_tienda" maxlength="40" required
                       class="form-control" value="<?= h((string) ($_POST['direcc_tienda'] ?? $tienda['direcc_tienda'])) ?>">
            </div>
            <div class="col-md-3">
                <label for="ciudad" class="form-label">Ciudad *</label>
                <input type="text" id="ciudad" name="ciudad" maxlength="15" required
                       class="form-control" value="<?= h((string) ($_POST['ciudad'] ?? $tienda['ciudad'])) ?>">
            </div>
            <div class="col-md-1">
                <label for="estado" class="form-label">Estado</label>
                <input type="text" id="estado" name="estado" maxlength="2"
                       class="form-control" value="<?= h((string) ($_POST['estado'] ?? $tienda['estado'])) ?>">
            </div>
            <div class="col-md-1">
                <label for="pais" class="form-label">País</label>
                <input type="text" id="pais" name="pais" maxlength="3"
                       class="form-control" value="<?= h((string) ($_POST['pais'] ?? $tienda['pais'])) ?>">
            </div>
            <div class="col-md-1">
                <label for="cod_postal" class="form-label">C.P.</label>
                <input type="text" id="cod_postal" name="cod_postal" maxlength="5"
                       class="form-control" value="<?= h((string) ($_POST['cod_postal'] ?? $tienda['cod_postal'])) ?>">
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Actualizar Tienda
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>