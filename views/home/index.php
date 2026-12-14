<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="hero">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <p class="eyebrow mb-3">El teu espai de feina</p>
            <h1 class="mb-4">Les teves tasques, ben organitzades.</h1>
            <p class="hero-copy fs-5 mb-4">
                Crea, consulta, actualitza i elimina tasques des d’un mateix lloc.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary btn-lg" href="<?= View::escape(Router::url('/tasques')) ?>">
                    <i class="bi bi-list-check me-2" aria-hidden="true"></i>Veure tasques
                </a>
                <a class="btn btn-outline-secondary btn-lg" href="<?= View::escape(Router::url('/tasques/create')) ?>">
                    <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Crear una tasca
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-flex justify-content-center">
            <div class="display-1 text-primary opacity-75" aria-hidden="true">
                <i class="bi bi-check2-circle"></i>
            </div>
        </div>
    </div>
</section>

<section class="row g-3 mt-4" aria-label="Funcionalitats">
    <div class="col-md-4">
        <div class="content-card h-100">
            <i class="bi bi-plus-circle text-primary fs-3" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Afegeix</h2>
            <p class="text-muted-custom mb-0">Anota una tasca nova quan la necessitis.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="content-card h-100">
            <i class="bi bi-pencil-square text-primary fs-3" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Actualitza</h2>
            <p class="text-muted-custom mb-0">Canvia el nom de les tasques existents.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="content-card h-100">
            <i class="bi bi-check2-all text-primary fs-3" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Consulta</h2>
            <p class="text-muted-custom mb-0">Consulta el llistat i el total de tasques.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>