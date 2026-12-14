<?php

/**
 * Consulta i modifica les tasques guardades a MySQL.
 */
class Tasca
{
    private $db;

    /**
     * Rep la connexió PDO des del controlador.
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retorna totes les tasques.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT id, nom FROM tasques ORDER BY id DESC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Cerca una tasca pel seu identificador o retorna null.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nom FROM tasques WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $tasca = $stmt->fetch();

        return $tasca ?: null;
    }

    /**
     * Desa una tasca nova.
     */
    public function create(string $nom): void
    {
        $stmt = $this->db->prepare('INSERT INTO tasques (nom) VALUES (:nom)');
        $stmt->execute(['nom' => $nom]);
    }

    /**
     * Actualitza el nom d'una tasca existent.
     */
    public function update(int $id, string $nom): void
    {
        $stmt = $this->db->prepare('UPDATE tasques SET nom = :nom WHERE id = :id');
        $stmt->execute([
            'nom' => $nom,
            'id' => $id,
        ]);
    }

    /**
     * Elimina una tasca.
     */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tasques WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}