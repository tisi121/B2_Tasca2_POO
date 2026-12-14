<?php

/**
 * Coordina les peticions CRUD de les tasques.
 */
class TaskController
{
    private $taskModel;
    private $validator;

    /**
     * Comparteix la connexió Singleton amb el model de tasques.
     */
    public function __construct()
    {
        $this->taskModel = null;
        $this->validator = new Validator();
    }

    /**
     * Mostra el llistat i el total de tasques.
     */
    public function index(): void
    {
        try {
            $tasks = $this->getTaskModel()->getAll();
        } catch (PDOException $exception) {
            $this->showDatabaseError($exception);
            return;
        }

        View::render('tasques/index', [
            'titol' => 'Tasques',
            'tasks' => $tasks,
            'total' => count($tasks),
            'breadcrumbs' => [
                ['label' => 'Tasques', 'url' => null],
            ],
        ]);
    }

    /**
     * Mostra el formulari de creació buit.
     */
    public function create(): void
    {
        View::render('tasques/create', [
            'titol' => 'Nova tasca',
            'nom' => '',
            'error' => null,
            'breadcrumbs' => [
                ['label' => 'Tasques', 'url' => Router::url('/tasques')],
                ['label' => 'Nova tasca', 'url' => null],
            ],
        ]);
    }

    /**
     * Valida i desa una tasca nova.
     */
    public function store(): void
    {
        $result = $this->validator->validateName($_POST['nom'] ?? null);

        if ($result['error'] !== null) {
            $this->showCreateForm($result['input'], $result['error']);
            return;
        }

        try {
            $this->getTaskModel()->create($result['value']);
        } catch (PDOException $exception) {
            $this->showDatabaseError($exception);
            return;
        }

        FlashMessages::add('success', 'La tasca s’ha creat correctament.');
        $this->redirect('/tasques');
    }

    /**
     * Carrega les dades i mostra el formulari d'edició.
     */
    public function edit(string $id): void
    {
        $task = $this->findTask($id);

        if ($task === null) {
            return;
        }

        View::render('tasques/edit', [
            'titol' => 'Editar tasca',
            'task' => $task,
            'nom' => $task['nom'],
            'error' => null,
            'breadcrumbs' => [
                ['label' => 'Tasques', 'url' => Router::url('/tasques')],
                ['label' => 'Editar tasca', 'url' => null],
            ],
        ]);
    }

    /**
     * Valida les dades i actualitza una tasca.
     */
    public function update(string $id): void
    {
        $task = $this->findTask($id);

        if ($task === null) {
            return;
        }

        $result = $this->validator->validateName($_POST['nom'] ?? null);

        if ($result['error'] !== null) {
            $this->showEditForm($task, $result['input'], $result['error']);
            return;
        }

        try {
            $this->getTaskModel()->update((int) $task['id'], $result['value']);
        } catch (PDOException $exception) {
            $this->showDatabaseError($exception);
            return;
        }

        FlashMessages::add('success', 'La tasca s’ha actualitzat correctament.');
        $this->redirect('/tasques');
    }

    /**
     * Elimina una tasca existent després de la confirmació del formulari.
     */
    public function delete(string $id): void
    {
        $task = $this->findTask($id);

        if ($task === null) {
            return;
        }

        try {
            $this->getTaskModel()->delete((int) $task['id']);
        } catch (PDOException $exception) {
            $this->showDatabaseError($exception);
            return;
        }

        FlashMessages::add('success', 'La tasca s’ha eliminat correctament.');
        $this->redirect('/tasques');
    }

    /**
     * Valida l'identificador i comprova que la tasca existeixi.
     */
    private function findTask(string $value): ?array
    {
        $id = $this->validator->validateId($value);

        if ($id === null) {
            (new HomeController())->notFound();
            return null;
        }

        try {
            $task = $this->getTaskModel()->find($id);
        } catch (PDOException $exception) {
            $this->showDatabaseError($exception);
            return null;
        }

        if ($task === null) {
            (new HomeController())->notFound();
            return null;
        }

        return $task;
    }

    /**
     * Crea el model només quan una acció necessita accedir a MySQL.
     */
    private function getTaskModel(): Tasca
    {
        if ($this->taskModel === null) {
            $pdo = Database::getInstance()->getConnection();
            $this->taskModel = new Tasca($pdo);
        }

        return $this->taskModel;
    }

    /**
     * Torna a mostrar el formulari de creació amb el valor introduït.
     */
    private function showCreateForm(string $nom, string $error): void
    {
        View::render('tasques/create', [
            'titol' => 'Nova tasca',
            'nom' => $nom,
            'error' => $error,
            'breadcrumbs' => [
                ['label' => 'Tasques', 'url' => Router::url('/tasques')],
                ['label' => 'Nova tasca', 'url' => null],
            ],
        ]);
    }

    /**
     * Torna a mostrar l'edició amb el valor introduït i l'error.
     */
    private function showEditForm(array $task, string $nom, string $error): void
    {
        View::render('tasques/edit', [
            'titol' => 'Editar tasca',
            'task' => $task,
            'nom' => $nom,
            'error' => $error,
            'breadcrumbs' => [
                ['label' => 'Tasques', 'url' => Router::url('/tasques')],
                ['label' => 'Editar tasca', 'url' => null],
            ],
        ]);
    }

    /**
     * Registra l'error tècnic i mostra un missatge segur per a l'usuari.
     */
    private function showDatabaseError(PDOException $exception): void
    {
        error_log($exception->getMessage());
        (new HomeController())->serverError();
    }

    /**
     * Redirigeix a una ruta respectant la carpeta base.
     */
    private function redirect(string $path): void
    {
        header('Location: ' . Router::url($path));
        exit;
    }
}