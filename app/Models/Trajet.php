<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Modèle chargé de la gestion des trajets.
 */
class Trajet
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Récupère les trajets futurs ayant des places disponibles.
     */
    public function getAvailableTrajets(): array
    {
        $sql = "
            SELECT
                t.id,
                t.employe_id,
                ad.ville AS depart,
                t.date_depart,
                aa.ville AS destination,
                t.date_arrivee,
                t.places_totales,
                t.places_disponibles
            FROM trajets t
            INNER JOIN agences ad
                ON t.agence_depart_id = ad.id
            INNER JOIN agences aa
                ON t.agence_arrivee_id = aa.id
            WHERE t.date_depart > NOW()
                AND t.places_disponibles > 0
            ORDER BY t.date_depart ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un trajet et les coordonnées de son conducteur.
     */
    public function getTrajetById(int $id): ?array
    {
        $sql = "
            SELECT
                t.id,
                t.employe_id,
                t.agence_depart_id,
                t.agence_arrivee_id,
                ad.ville AS depart,
                t.date_depart,
                aa.ville AS destination,
                t.date_arrivee,
                t.places_totales,
                t.places_disponibles,
                e.nom,
                e.prenom,
                e.telephone,
                e.email
            FROM trajets t
            INNER JOIN agences ad
                ON t.agence_depart_id = ad.id
            INNER JOIN agences aa
                ON t.agence_arrivee_id = aa.id
            INNER JOIN employes e
                ON t.employe_id = e.id
            WHERE t.id = :id
                AND t.date_depart > NOW()
                AND t.places_disponibles > 0
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

        return $trajet !== false ? $trajet : null;
    }

    /**
     * Enregistre un nouveau trajet.
     */
    public function create(
        int $employeId,
        int $agenceDepartId,
        int $agenceArriveeId,
        string $dateDepart,
        string $dateArrivee,
        int $placesTotales
    ): bool {
        $sql = "
            INSERT INTO trajets (
                employe_id,
                agence_depart_id,
                agence_arrivee_id,
                date_depart,
                date_arrivee,
                places_totales,
                places_disponibles
            ) VALUES (
                :employe_id,
                :agence_depart_id,
                :agence_arrivee_id,
                :date_depart,
                :date_arrivee,
                :places_totales,
                :places_disponibles
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'employe_id' => $employeId,
            'agence_depart_id' => $agenceDepartId,
            'agence_arrivee_id' => $agenceArriveeId,
            'date_depart' => $dateDepart,
            'date_arrivee' => $dateArrivee,
            'places_totales' => $placesTotales,
            'places_disponibles' => $placesTotales
        ]);
    }

    /**
     * Récupère un trajet appartenant à un employé.
     */
    public function getOwnedTrajet(
        int $id,
        int $employeId
    ): ?array {
        $sql = "
            SELECT *
            FROM trajets
            WHERE id = :id
                AND employe_id = :employe_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'employe_id' => $employeId
        ]);

        $trajet = $stmt->fetch(PDO::FETCH_ASSOC);

        return $trajet !== false ? $trajet : null;
    }

    /**
     * Modifie un trajet appartenant à un employé.
     */
    public function update(
        int $id,
        int $employeId,
        int $agenceDepartId,
        int $agenceArriveeId,
        string $dateDepart,
        string $dateArrivee,
        int $placesTotales
    ): bool {
        $sql = "
            UPDATE trajets
            SET
                agence_depart_id = :agence_depart_id,
                agence_arrivee_id = :agence_arrivee_id,
                date_depart = :date_depart,
                date_arrivee = :date_arrivee,
                places_disponibles = :nouvelles_places
                    - (places_totales - places_disponibles),
                places_totales = :places_totales
            WHERE id = :id
                AND employe_id = :employe_id
                AND :capacite >= (
                    places_totales - places_disponibles
                )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'agence_depart_id' => $agenceDepartId,
            'agence_arrivee_id' => $agenceArriveeId,
            'date_depart' => $dateDepart,
            'date_arrivee' => $dateArrivee,
            'nouvelles_places' => $placesTotales,
            'places_totales' => $placesTotales,
            'id' => $id,
            'employe_id' => $employeId,
            'capacite' => $placesTotales
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Supprime un trajet appartenant à un employé.
     */
    public function delete(
        int $id,
        int $employeId
    ): bool {
        $sql = "
            DELETE FROM trajets
            WHERE id = :id
                AND employe_id = :employe_id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'employe_id' => $employeId
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Récupère tous les trajets pour l'administration.
     *
     * Inclut les trajets passés et complets.
     */
    public function getAll(): array
    {
        $sql = "
            SELECT
                t.id,
                t.employe_id,
                ad.ville AS depart,
                aa.ville AS destination,
                t.date_depart,
                t.date_arrivee,
                t.places_totales,
                t.places_disponibles,
                e.nom,
                e.prenom,
                e.email,
                CASE
                    WHEN t.date_depart <= NOW()
                        THEN 'passe'
                    WHEN t.places_disponibles <= 0
                        THEN 'complet'
                    ELSE 'disponible'
                END AS statut
            FROM trajets t
            INNER JOIN agences ad
                ON t.agence_depart_id = ad.id
            INNER JOIN agences aa
                ON t.agence_arrivee_id = aa.id
            INNER JOIN employes e
                ON t.employe_id = e.id
            ORDER BY t.date_depart DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Supprime un trajet depuis l'administration.
     *
     * Les droits administrateur doivent être vérifiés
     * dans le contrôleur avant l'appel de cette méthode.
     */
    public function deleteByAdmin(int $id): bool
    {
        $sql = "
            DELETE FROM trajets
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}