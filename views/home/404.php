<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="content-card text-center py-5">
    <p class="not-found-code mb-3">404</p>
    <h1 class="h2">No hem trobat aquesta pàgina</h1>
    <p class="text-muted-custom mb-4">La ruta o la tasca que busques no existeix.</p>
    <a class="btn btn-primary" href="<?= View::escape(Router::url('/')) ?>">
        <i class="bi bi-house me-2" aria-hidden="true"></i>Torna a l’inici
    </a>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>