<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Eliminar Título';
$baseUrl = '../..';
$activeMenu = 'titulos';

$errorMsg = null;
$id = trim((string) ($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
$titulo = null;

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($tituloModel->delete($id)) {
            header('Location: index.php?msg=eliminado');
            exit;
        }
        $errorMsg = 'No se pudo eliminar el título.';
    }

    $titulo = $tituloModel->getById($id);
    if ($titulo === null && $errorMsg === null) {
        $errorMsg = 'Título no encontrado.';
    }
} catch (Throwable $e) {
    $errorMsg = $e->getMessage();
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Eliminar Título</h1>
        <p class="text-muted mb-0">Confirma si deseas eliminar este libro del catálogo.</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($errorMsg !== null): ?>
    <div class="alert alert-danger" role="alert"><?= h($errorMsg) ?></div>
<?php endif; ?>

<?php if ($titulo !== null): ?>
<div class="card border-danger shadow-sm">
    <div class="card-body">
        <p class="fs-5">
            ¿Estás seguro de que deseas eliminar el libro
            <strong><?= h((string) $titulo['titulo']) ?></strong>
            (ID: <code><?= h((string) $titulo['id_titulo']) ?></code>)?
        </p>
        <p class="text-muted small">
            Categoría: <?= h((string) $titulo['tipo']) ?> | Editorial ID: <?= h((string) $titulo['id_pub']) ?>
        </p>
        <form method="POST" action="eliminar.php?id=<?= urlencode((string) $titulo['id_titulo']) ?>">
            <input type="hidden" name="id_titulo" value="<?= h((string) $titulo['id_titulo']) ?>">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>Sí, Eliminar
            </button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>