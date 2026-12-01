<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Modèle chargé de la gestion des agences.
 */
class Agence
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Récupère toutes les agences.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = "
            SELECT id, ville
            FROM agences
            ORDER BY ville ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifie si une agence existe.
     */
    public function exists(int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM agences WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Récupère une agence par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT id, ville
            FROM agences
            WHERE id = :id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $agence = $stmt->fetch(PDO::FETCH_ASSOC);

        return $agence !== false ? $agence : null;
    }

    /**
     * Vérifie si une ville existe déjà.
     */
    public function villeExists(
        string $ville,
        ?int $excludeId = null
    ): bool {
        $sql = "
            SELECT COUNT(*)
            FROM agences
            WHERE ville = :ville
        ";

        $params = ['ville' => $ville];

        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Ajoute une nouvelle agence.
     */
    public function create(string $ville): bool
    {
        $sql = "
            INSERT INTO agences (ville)
            VALUES (:ville)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'ville' => $ville
        ]);
    }

    /**
     * Modifie une agence existante.
     */
    public function update(
        int $id,
        string $ville
    ): bool {
        $sql = "
            UPDATE agences
            SET ville = :ville
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'ville' => $ville
        ]);
    }

    /**
     * Vérifie si une agence est utilisée dans un trajet.
     */
    public function isUsed(int $id): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM trajets
            WHERE agence_depart_id = :depart_id
                OR agence_arrivee_id = :arrivee_id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'depart_id' => $id,
            'arrivee_id' => $id
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Supprime une agence non utilisée.
     */
    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM agences
            WHERE id = :id
            AND NOT EXISTS (
                SELECT 1
                FROM trajets
                WHERE agence_depart_id = :depart_id
                    OR agence_arrivee_id = :arrivee_id
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'depart_id' => $id,
            'arrivee_id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}