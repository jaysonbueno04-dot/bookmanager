<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Tiendas';
$baseUrl = '../..';
$activeMenu = 'tiendas';

$errorMsg = null;
$successMsg = null;
$tiendas = [];

if (isset($_GET['msg'])) {
    $successMsg = match ($_GET['msg']) {
        'creado' => 'Tienda registrada correctamente.',
        'actualizado' => 'Tienda actualizada correctamente.',
        'eliminado' => 'Tienda eliminada correctamente.',
        default => null,
    };
}

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tiendas = $tiendaModel->getAll();
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Red de Tiendas</h1>
        <p class="text-muted mb-0">Administración de tiendas distribuidoras en <code>dblibreria</code>.</p>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Nueva Tienda
    </a>
</div>

<?php if ($successMsg !== null): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= h($successMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger" role="alert"><?= h($errorMsg) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>C.P.</th>
                        <th>Términos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tiendas)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No hay tiendas registradas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tiendas as $t): ?>
                            <tr>
                                <td><code><?= h((string) $t['id_tienda']) ?></code></td>
                                <td class="fw-semibold"><?= h((string) $t['nombre_tienda']) ?></td>
                                <td><?= h((string) $t['direcc_tienda']) ?></td>
                                <td><?= h((string) $t['ciudad']) ?></td>
                                <td><?= h((string) $t['estado']) ?></td>
                                <td><?= h((string) $t['pais']) ?></td>
                                <td><?= h((string) $t['cod_postal']) ?></td>
                                <td><span class="badge text-bg-info"><?= h((string) $t['terminos']) ?></span></td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= urlencode((string) $t['id_tienda']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string) $t['id_tienda']) ?>"
                                       class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>