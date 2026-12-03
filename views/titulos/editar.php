<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Editar Título';
$baseUrl = '../..';
$activeMenu = 'titulos';

$errorMsg = null;
$id = trim((string) ($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
$titulo = null;
$publicadores = [];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($tituloModel->update($id, $_POST)) {
            header('Location: index.php?msg=actualizado');
            exit;
        }
        $errorMsg = 'No se pudo actualizar el título.';
    }

    $titulo = $tituloModel->getById($id);
    if ($titulo === null && $errorMsg === null) {
        $errorMsg = 'Título no encontrado.';
    }
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
    if ($id !== '' && $titulo === null) {
        try {
            $db = (new Database())->getConnection();
            $m = new Titulo($db);
            $titulo = $m->getById($id);
            if (empty($publicadores)) {
                $publicadores = $m->getPublicadores();
            }
        } catch (Throwable) {
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Editar Título</h1>
        <p class="text-muted mb-0">Actualiza la información del libro seleccionado.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger" role="alert"><?= h($errorMsg) ?></div>
<?php endif; ?>

<?php if ($titulo !== null): ?>
<?php
    $selectedPub = (string) ($_POST['id_pub'] ?? $titulo['id_pub']);
    $selectedContrato = (string) ($_POST['contrato'] ?? $titulo['contrato']);
    $fechaVal = $_POST['fecha_pub'] ?? (!empty($titulo['fecha_pub']) ? date('Y-m-d', strtotime((string) $titulo['fecha_pub'])) : date('Y-m-d'));
?>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="editar.php?id=<?= urlencode((string) $titulo['id_titulo']) ?>" class="row g-3">
            <input type="hidden" name="id_titulo" value="<?= h((string) $titulo['id_titulo']) ?>">
            <div class="col-md-3">
                <label class="form-label">ID Título</label>
                <input type="text" class="form-control" value="<?= h((string) $titulo['id_titulo']) ?>" disabled>
            </div>
            <div class="col-md-6">
                <label for="titulo" class="form-label">Título del Libro *</label>
                <input type="text" id="titulo" name="titulo" maxlength="60" required
                       class="form-control" value="<?= h((string) ($_POST['titulo'] ?? $titulo['titulo'])) ?>">
            </div>
            <div class="col-md-3">
                <label for="tipo" class="form-label">Categoría / Tipo</label>
                <input type="text" id="tipo" name="tipo" maxlength="15"
                       class="form-control" value="<?= h((string) ($_POST['tipo'] ?? $titulo['tipo'])) ?>">
            </div>
            <div class="col-md-4">
                <label for="id_pub" class="form-label">Editorial (Publicador) *</label>
                <select id="id_pub" name="id_pub" class="form-select" required>
                    <option value="">-- Seleccione una editorial --</option>
                    <?php foreach ($publicadores as $pub): ?>
                        <option value="<?= h((string) $pub['id_pub']) ?>"
                            <?= $selectedPub === (string) $pub['id_pub'] ? 'selected' : '' ?>>
                            <?= h((string) $pub['nombre_pub']) ?> (<?= h((string) $pub['id_pub']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="precio" class="form-label">Precio ($)</label>
                <input type="number" step="0.01" min="0" id="precio" name="precio"
                       class="form-control" value="<?= h((string) ($_POST['precio'] ?? ($titulo['precio'] ?? ''))) ?>">
            </div>
            <div class="col-md-2">
                <label for="avance" class="form-label">Avance ($)</label>
                <input type="number" step="0.01" min="0" id="avance" name="avance"
                       class="form-control" value="<?= h((string) ($_POST['avance'] ?? ($titulo['avance'] ?? ''))) ?>">
            </div>
            <div class="col-md-2">
                <label for="total_ventas" class="form-label">Total Ventas</label>
                <input type="number" min="0" id="total_ventas" name="total_ventas"
                       class="form-control" value="<?= h((string) ($_POST['total_ventas'] ?? ($titulo['total_ventas'] ?? ''))) ?>">
            </div>
            <div class="col-md-2">
                <label for="contrato" class="form-label">Contrato</label>
                <select id="contrato" name="contrato" class="form-select">
                    <option value="1" <?= $selectedContrato === '1' ? 'selected' : '' ?>>1 - Activo</option>
                    <option value="0" <?= $selectedContrato === '0' ? 'selected' : '' ?>>0 - Pendiente</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="fecha_pub" class="form-label">Fecha de Publicación</label>
                <input type="date" id="fecha_pub" name="fecha_pub"
                       class="form-control" value="<?= h((string) $fechaVal) ?>">
            </div>
            <div class="col-md-8">
                <label for="notas" class="form-label">Notas / Descripción</label>
                <input type="text" id="notas" name="notas" maxlength="255"
                       class="form-control" value="<?= h((string) ($_POST['notas'] ?? $titulo['notas'])) ?>">
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Actualizar Título
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>