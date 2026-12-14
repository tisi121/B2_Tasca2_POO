<?php

/**
 * Manté una única connexió PDO durant la petició actual.
 */
class Database
{
    private static $instance = null;
    private $connection;

    /**
     * Crea la connexió amb la configuració habitual de XAMPP.
     */
    private function __construct()
    {
        $dsn = 'mysql:host=localhost;dbname=mini_mvc;charset=utf8mb4';
        $this->connection = new PDO($dsn, 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    /**
     * Retorna la instància única de la connexió.
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Retorna la connexió PDO per als models.
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}