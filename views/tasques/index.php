<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">Panell de tasques</p>
        <h1 class="h2 mb-1">Les teves tasques</h1>
        <p class="text-muted-custom mb-0">
            <?= View::escape($total) ?> <?= $total === 1 ? 'tasca registrada' : 'tasques registrades' ?>.
        </p>
    </div>
    <a class="btn btn-primary" href="<?= View::escape(Router::url('/tasques/create')) ?>">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nova tasca
    </a>
</div>

<section class="content-card">
    <?php if (empty($tasks)): ?>
        <div class="empty-state">
            <span class="bi bi-clipboard2-check" aria-hidden="true"></span>
            <h2 class="h4">Encara no hi ha tasques</h2>
            <p class="mb-3">Crea la primera i començaràs a veure-la aquí.</p>
            <a class="btn btn-primary" href="<?= View::escape(Router::url('/tasques/create')) ?>">Crear una tasca</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table task-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nom de la tasca</th>
                        <th scope="col" class="text-end">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td class="text-muted-custom"><?= View::escape($task['id']) ?></td>
                            <td class="task-name"><?= View::escape($task['nom']) ?></td>
                            <td class="task-actions text-end">
                                <a
                                    class="btn btn-sm btn-outline-primary"
                                    href="<?= View::escape(Router::url('/tasques/' . $task['id'] . '/edit')) ?>"
                                    aria-label="Editar <?= View::escape($task['nom']) ?>"
                                >
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    <span class="d-none d-md-inline ms-1">Editar</span>
                                </a>
                                <form
                                    class="d-inline"
                                    method="POST"
                                    action="<?= View::escape(Router::url('/tasques/' . $task['id'] . '/delete')) ?>"
                                    onsubmit="return confirm('Vols eliminar aquesta tasca?')"
                                >
                                    <button
                                        class="btn btn-sm btn-outline-danger"
                                        type="submit"
                                        aria-label="Eliminar <?= View::escape($task['nom']) ?>"
                                    >
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                        <span class="d-none d-md-inline ms-1">Eliminar</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>