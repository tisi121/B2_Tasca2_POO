<?php

/**
 * Desa avisos de sessió i els retorna una sola vegada.
 */
class FlashMessages
{
    private static $tipusPermesos = ['success', 'error', 'warning', 'info'];

    /**
     * Afegeix un missatge flash a la sessió actual.
     */
    public static function add(string $type, string $message): void
    {
        if (!in_array($type, self::$tipusPermesos, true)) {
            throw new InvalidArgumentException('El tipus de missatge flash no és vàlid.');
        }

        if (!isset($_SESSION['flash_messages'])) {
            $_SESSION['flash_messages'] = [];
        }

        $_SESSION['flash_messages'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * Retorna els missatges pendents i els esborra de la sessió.
     */
    public static function getAll(): array
    {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);

        return is_array($messages) ? $messages : [];
    }
}