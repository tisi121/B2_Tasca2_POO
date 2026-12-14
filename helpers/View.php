<?php

/**
 * Carrega una plantilla i li passa les dades que necessita.
 */
class View
{
    /**
     * Renderitza una vista de la carpeta views.
     */
    public static function render(string $view, array $data = []): void
    {
        $file = __DIR__ . '/../views/' . $view . '.php';

        if (!is_file($file)) {
            throw new RuntimeException('No s’ha trobat la vista sol·licitada.');
        }

        extract($data, EXTR_SKIP);
        require $file;
    }

    /**
     * Escapa text abans de mostrar-lo en una pàgina HTML.
     */
    public static function escape($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}