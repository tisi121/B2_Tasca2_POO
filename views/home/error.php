<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="content-card text-center py-5">
    <div class="display-3 text-warning mb-3" aria-hidden="true">
        <i class="bi bi-exclamation-triangle"></i>
    </div>
    <h1 class="h2">No s’ha pogut completar la petició</h1>
    <p class="text-muted-custom mb-4">Comprova la connexió amb la base de dades i torna-ho a provar.</p>
    <a class="btn btn-primary" href="<?= View::escape(Router::url('/tasques')) ?>">
        <i class="bi bi-arrow-clockwise me-2" aria-hidden="true"></i>Torna a provar
    </a>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>