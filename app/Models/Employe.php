<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Employe
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Recherche un employé par son adresse e-mail.
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT id, nom, prenom, telephone,
                       email, mot_de_passe, role
                FROM employes
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $employe = $stmt->fetch(PDO::FETCH_ASSOC);

        return $employe ?: null;
    }

    /**
     * Authentifie un employé.
     */
    public function authenticate(
        string $email,
        string $password
    ): ?array {
        $employe = $this->findByEmail($email);

        if ($employe === null) {
            return null;
        }

        if (!password_verify(
            $password,
            $employe['mot_de_passe']
        )) {
            return null;
        }

        unset($employe['mot_de_passe']);

        return $employe;
    }

    /**
     * Récupère la liste de tous les employés.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = "
            SELECT
                id,
                nom,
                prenom,
                telephone,
                email,
                role
            FROM employes
            ORDER BY nom ASC, prenom ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}