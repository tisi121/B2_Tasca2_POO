<?php

/**
 * Gestiona la pàgina d'inici i les respostes generals d'error.
 */
class HomeController
{
    /**
     * Mostra la portada de l'aplicació.
     */
    public function index(): void
    {
        View::render('home/index', [
            'titol' => 'Inici',
            'breadcrumbs' => [],
        ]);
    }

    /**
     * Mostra la pàgina 404 amb el codi HTTP corresponent.
     */
    public function notFound(): void
    {
        http_response_code(404);
        View::render('home/404', [
            'titol' => 'Pàgina no trobada',
            'breadcrumbs' => [
                ['label' => '404', 'url' => null],
            ],
        ]);
    }

    /**
     * Mostra una resposta 500 sense exposar detalls interns de la connexió.
     */
    public function serverError(): void
    {
        http_response_code(500);
        View::render('home/error', [
            'titol' => 'Error del servidor',
            'breadcrumbs' => [
                ['label' => 'Error', 'url' => null],
            ],
        ]);
    }
}