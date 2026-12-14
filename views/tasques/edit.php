<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="content-card mx-auto" style="max-width: 42rem;">
    <p class="eyebrow mb-1">Editar tasca #<?= View::escape($task['id']) ?></p>
    <h1 class="h2 mb-2">Actualitza la tasca</h1>
    <p class="text-muted-custom mb-4">Canvia el nom i desa els canvis.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= View::escape($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= View::escape(Router::url('/tasques/' . $task['id'])) ?>">
        <div class="mb-4">
            <label for="nom" class="form-label fw-semibold">Nom de la tasca</label>
            <input
                class="form-control"
                id="nom"
                name="nom"
                type="text"
                maxlength="255"
                value="<?= View::escape($nom ?? $task['nom']) ?>"
                required
                autofocus
            >
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Desar canvis
            </button>
            <a class="btn btn-outline-secondary" href="<?= View::escape(Router::url('/tasques')) ?>">Cancel·lar</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>