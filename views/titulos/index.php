<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Títulos';
$baseUrl = '../..';
$activeMenu = 'titulos';

$errorMsg = null;
$successMsg = null;
$titulos = [];

if (isset($_GET['msg'])) {
    $successMsg = match ($_GET['msg']) {
        'creado' => 'Título registrado correctamente.',
        'actualizado' => 'Título actualizado correctamente.',
        'eliminado' => 'Título eliminado correctamente.',
        default => null,
    };
}

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $titulos = $tituloModel->getAll();
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Catálogo de Títulos</h1>
        <p class="text-muted mb-0">Gestión de libros e inventario editorial.</p>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Nuevo Título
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
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Contrato</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($titulos)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No hay títulos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($titulos as $lib): ?>
                            <tr>
                                <td><code><?= h((string) $lib['id_titulo']) ?></code></td>
                                <td class="fw-semibold"><?= h((string) $lib['titulo']) ?></td>
                                <td><span class="badge text-bg-secondary"><?= h((string) $lib['tipo']) ?></span></td>
                                <td><?= h((string) ($lib['nombre_pub'] ?? $lib['id_pub'])) ?></td>
                                <td>
                                    <?= $lib['precio'] !== null
                                        ? '$' . number_format((float) $lib['precio'], 2)
                                        : '<span class="text-muted">N/D</span>' ?>
                                </td>
                                <td><?= $lib['total_ventas'] !== null ? (int) $lib['total_ventas'] : 0 ?></td>
                                <td>
                                    <?= ((string) $lib['contrato']) === '1'
                                        ? '<span class="badge text-bg-success">Activo</span>'
                                        : '<span class="badge text-bg-warning">Pendiente</span>' ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= urlencode((string) $lib['id_titulo']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string) $lib['id_titulo']) ?>"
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