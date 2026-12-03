<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Crear Título';
$baseUrl = '../..';
$activeMenu = 'titulos';

$errorMsg = null;
$publicadores = [];
$formData = [
    'id_titulo' => '',
    'titulo' => '',
    'tipo' => 'business',
    'id_pub' => '',
    'precio' => '',
    'avance' => '0',
    'total_ventas' => '0',
    'notas' => '',
    'fecha_pub' => date('Y-m-d'),
    'contrato' => '1',
];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData = array_merge($formData, $_POST);
        if ($tituloModel->create($formData)) {
            header('Location: index.php?msg=creado');
            exit;
        }
        $errorMsg = 'No se pudo registrar el título.';
    }
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Registrar Nuevo Título</h1>
        <p class="text-muted mb-0">Añade un libro al catálogo y asígnale su editorial.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger" role="alert"><?= h($errorMsg) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="crear.php" class="row g-3">
            <div class="col-md-3">
                <label for="id_titulo" class="form-label">ID Título (máx. 6) *</label>
                <input type="text" id="id_titulo" name="id_titulo" maxlength="6" required
                       class="form-control" value="<?= h($formData['id_titulo']) ?>" placeholder="Ej. BK1001">
            </div>
            <div class="col-md-6">
                <label for="titulo" class="form-label">Título del Libro *</label>
                <input type="text" id="titulo" name="titulo" maxlength="60" required
                       class="form-control" value="<?= h($formData['titulo']) ?>">
            </div>
            <div class="col-md-3">
                <label for="tipo" class="form-label">Categoría / Tipo</label>
                <input type="text" id="tipo" name="tipo" maxlength="15"
                       class="form-control" value="<?= h($formData['tipo']) ?>" placeholder="business">
            </div>
            <div class="col-md-4">
                <label for="id_pub" class="form-label">Editorial (Publicador) *</label>
                <select id="id_pub" name="id_pub" class="form-select" required>
                    <option value="">-- Seleccione una editorial --</option>
                    <?php foreach ($publicadores as $pub): ?>
                        <option value="<?= h((string) $pub['id_pub']) ?>"
                            <?= $formData['id_pub'] === (string) $pub['id_pub'] ? 'selected' : '' ?>>
                            <?= h((string) $pub['nombre_pub']) ?> (<?= h((string) $pub['id_pub']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="precio" class="form-label">Precio ($)</label>
                <input type="number" step="0.01" min="0" id="precio" name="precio"
                       class="form-control" value="<?= h((string) $formData['precio']) ?>">
            </div>
            <div class="col-md-2">
                <label for="avance" class="form-label">Avance ($)</label>
                <input type="number" step="0.01" min="0" id="avance" name="avance"
                       class="form-control" value="<?= h((string) $formData['avance']) ?>">
            </div>
            <div class="col-md-2">
                <label for="total_ventas" class="form-label">Total Ventas</label>
                <input type="number" min="0" id="total_ventas" name="total_ventas"
                       class="form-control" value="<?= h((string) $formData['total_ventas']) ?>">
            </div>
            <div class="col-md-2">
                <label for="contrato" class="form-label">Contrato</label>
                <select id="contrato" name="contrato" class="form-select">
                    <option value="1" <?= $formData['contrato'] === '1' ? 'selected' : '' ?>>1 - Activo</option>
                    <option value="0" <?= $formData['contrato'] === '0' ? 'selected' : '' ?>>0 - Pendiente</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="fecha_pub" class="form-label">Fecha de Publicación</label>
                <input type="date" id="fecha_pub" name="fecha_pub"
                       class="form-control" value="<?= h((string) $formData['fecha_pub']) ?>">
            </div>
            <div class="col-md-8">
                <label for="notas" class="form-label">Notas / Descripción</label>
                <input type="text" id="notas" name="notas" maxlength="255"
                       class="form-control" value="<?= h((string) $formData['notas']) ?>">
            </div>
            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i>Guardar Título
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>