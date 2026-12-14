<?php
$titol = $titol ?? 'Gestor de tasques';
$breadcrumbs = $breadcrumbs ?? [];
$flashMessages = FlashMessages::getAll();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::escape($titol) ?> · Gestor de tasques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= View::escape(Router::url('/assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= View::escape(Router::url('/')) ?>">
            <span class="brand-mark"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
            Tasques
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Obre el menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="<?= View::escape(Router::url('/')) ?>">Inici</a>
                <a class="nav-link" href="<?= View::escape(Router::url('/tasques')) ?>">Llistat de tasques</a>
            </div>
        </div>
    </div>
</nav>

<main class="site-main">
    <div class="container">
        <?php if (!empty($breadcrumbs)): ?>
            <nav aria-label="Fil d’Ariadna">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= View::escape(Router::url('/')) ?>">Inici</a>
                    </li>
                    <?php foreach ($breadcrumbs as $breadcrumb): ?>
                        <?php if (!empty($breadcrumb['url'])): ?>
                            <li class="breadcrumb-item">
                                <a href="<?= View::escape($breadcrumb['url']) ?>"><?= View::escape($breadcrumb['label']) ?></a>
                            </li>
                        <?php else: ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= View::escape($breadcrumb['label']) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <?php foreach ($flashMessages as $message): ?>
            <?php
            $alertTypes = [
                'success' => 'success',
                'error' => 'danger',
                'warning' => 'warning',
                'info' => 'info',
            ];
            $alertType = $alertTypes[$message['type']] ?? 'info';
            ?>
            <div class="alert alert-<?= View::escape($alertType) ?> alert-dismissible fade show" role="alert">
                <?= View::escape($message['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tanca"></button>
            </div>
        <?php endforeach; ?>