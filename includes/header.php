<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'BookManager';
$baseUrl = $baseUrl ?? '.';
$activeMenu = $activeMenu ?? 'inicio';

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> - BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= h($baseUrl) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <aside class="bg-dark text-white p-3" style="width: 250px; min-width: 250px;">
        <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-secondary">
            <i class="bi bi-book-half fs-4 text-warning"></i>
            <div>
                <div class="fw-bold fs-5">BookManager</div>
                <small class="text-secondary">Gestión de Librería</small>
            </div>
        </div>
        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link text-white <?= $activeMenu === 'inicio' ? 'active bg-primary' : '' ?>"
                   href="<?= h($baseUrl) ?>/index.php">
                    <i class="bi bi-speedometer2 me-2"></i>Inicio
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= $activeMenu === 'tiendas' ? 'active bg-primary' : '' ?>"
                   href="<?= h($baseUrl) ?>/views/tiendas/index.php">
                    <i class="bi bi-shop me-2"></i>Tiendas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= $activeMenu === 'titulos' ? 'active bg-primary' : '' ?>"
                   href="<?= h($baseUrl) ?>/views/titulos/index.php">
                    <i class="bi bi-journal-bookmark me-2"></i>Títulos
                </a>
            </li>
        </ul>
    </aside>

    <div class="flex-grow-1 d-flex flex-column">
        <nav class="navbar navbar-expand bg-white border-bottom px-4 py-3">
            <span class="navbar-brand mb-0 h1 fs-6 text-secondary">
                Sistema de Gestión de Librería (PHP 8 POO + PDO)
            </span>
        </nav>
        <main class="container-fluid p-4 flex-grow-1">