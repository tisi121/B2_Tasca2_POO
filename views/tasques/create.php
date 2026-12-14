<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="content-card mx-auto" style="max-width: 42rem;">
    <p class="eyebrow mb-1">Nova tasca</p>
    <h1 class="h2 mb-2">Afegeix una tasca</h1>
    <p class="text-muted-custom mb-4">Escriu un nom breu i clar, de fins a 255 caràcters.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= View::escape($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= View::escape(Router::url('/tasques')) ?>">
        <div class="mb-4">
            <label for="nom" class="form-label fw-semibold">Nom de la tasca</label>
            <input
                class="form-control"
                id="nom"
                name="nom"
                type="text"
                maxlength="255"
                value="<?= View::escape($nom ?? '') ?>"
                required
                autofocus
            >
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Crear tasca
            </button>
            <a class="btn btn-outline-secondary" href="<?= View::escape(Router::url('/tasques')) ?>">Cancel·lar</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>