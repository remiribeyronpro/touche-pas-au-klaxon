<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Database;
use App\Models\Trajet;
use PDO;
use PHPUnit\Framework\TestCase;

class TrajetTest extends TestCase
{
    private PDO $pdo;
    private Trajet $model;

    private int $employeId;
    private int $autreEmployeId;
    private int $departId;
    private int $destinationId;
    private int $trajetId;

    private string $dateDepart;
    private string $dateArrivee;

    protected function setUp(): void
    {
        $this->pdo = Database::getConnection();

        $database = $this->pdo
            ->query('SELECT DATABASE()')
            ->fetchColumn();

        $this->assertSame(
            'touche_pas_au_klaxon_test',
            $database
        );

        $this->pdo->beginTransaction();

        $this->model = new Trajet();

        // Creation des employes de test.
        $this->employeId = $this->createEmploye(
            'conducteur@test.local'
        );

        $this->autreEmployeId = $this->createEmploye(
            'autre@test.local'
        );

        // Creation des agences.
        $this->departId = $this->createAgence(
            'Depart Test'
        );

        $this->destinationId = $this->createAgence(
            'Destination Test'
        );

        // Dates dynamiques.
        $this->dateDepart = date(
            'Y-m-d H:i:s',
            strtotime('+1 day')
        );

        $this->dateArrivee = date(
            'Y-m-d H:i:s',
            strtotime('+2 days')
        );

        $this->model->create(
            $this->employeId,
            $this->departId,
            $this->destinationId,
            $this->dateDepart,
            $this->dateArrivee,
            4
        );

        $this->trajetId = (int) $this->pdo->lastInsertId();
    }

    protected function tearDown(): void
    {
        if (
            isset($this->pdo)
            && $this->pdo->inTransaction()
        ) {
            $this->pdo->rollBack();
        }
    }

    private function createEmploye(string $email): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO employes (
                nom,
                prenom,
                telephone,
                email,
                mot_de_passe,
                role
            ) VALUES (
                :nom,
                :prenom,
                :telephone,
                :email,
                :mot_de_passe,
                :role
            )
        ");

        $stmt->execute([
            'nom' => 'Test',
            'prenom' => 'Conducteur',
            'telephone' => '0600000000',
            'email' => $email,
            'mot_de_passe' => password_hash(
                'TestPassword123!',
                PASSWORD_DEFAULT
            ),
            'role' => 'utilisateur'
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    private function createAgence(string $ville): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO agences (ville)
            VALUES (:ville)
        ");

        $stmt->execute([
            'ville' => $ville
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Verifie la creation d'un trajet.
     */
    public function testCreateTrajet(): void
    {
        $this->assertTrue(
            $this->model->create(
                $this->employeId,
                $this->departId,
                $this->destinationId,
                $this->dateDepart,
                $this->dateArrivee,
                3
            )
        );

        $id = (int) $this->pdo->lastInsertId();

        $trajet = $this->model->getOwnedTrajet(
            $id,
            $this->employeId
        );

        $this->assertNotNull($trajet);
        $this->assertSame(
            3,
            (int) $trajet['places_totales']
        );
        $this->assertSame(
            3,
            (int) $trajet['places_disponibles']
        );
    }

    /**
     * Verifie les trajets disponibles.
     */
    public function testGetAvailableTrajets(): void
    {
        $trajets = $this->model->getAvailableTrajets();

        $ids = array_map(
            'intval',
            array_column($trajets, 'id')
        );

        $this->assertContains(
            $this->trajetId,
            $ids
        );
    }

    /**
     * Verifie les details d'un trajet.
     */
    public function testGetTrajetById(): void
    {
        $trajet = $this->model->getTrajetById(
            $this->trajetId
        );

        $this->assertNotNull($trajet);
        $this->assertSame(
            'Depart Test',
            $trajet['depart']
        );
        $this->assertSame(
            'Destination Test',
            $trajet['destination']
        );
        $this->assertSame(
            'conducteur@test.local',
            $trajet['email']
        );
    }

    /**
     * Verifie le proprietaire du trajet.
     */
    public function testGetOwnedTrajet(): void
    {
        $this->assertNotNull(
            $this->model->getOwnedTrajet(
                $this->trajetId,
                $this->employeId
            )
        );

        $this->assertNull(
            $this->model->getOwnedTrajet(
                $this->trajetId,
                $this->autreEmployeId
            )
        );
    }

    /**
     * Verifie la modification d'un trajet.
     */
    public function testUpdateTrajet(): void
    {
        $this->assertTrue(
            $this->model->update(
                $this->trajetId,
                $this->employeId,
                $this->departId,
                $this->destinationId,
                $this->dateDepart,
                $this->dateArrivee,
                5
            )
        );

        $trajet = $this->model->getOwnedTrajet(
            $this->trajetId,
            $this->employeId
        );

        $this->assertNotNull($trajet);

        $this->assertSame(
            5,
            (int) $trajet['places_totales']
        );

        $this->assertSame(
            5,
            (int) $trajet['places_disponibles']
        );
    }

    /**
     * Interdit la modification du trajet d'un autre employe.
     */
    public function testCannotUpdateOtherTrajet(): void
    {
        $this->assertFalse(
            $this->model->update(
                $this->trajetId,
                $this->autreEmployeId,
                $this->departId,
                $this->destinationId,
                $this->dateDepart,
                $this->dateArrivee,
                5
            )
        );
    }

    /**
     * Verifie la suppression par le proprietaire.
     */
    public function testDeleteTrajet(): void
    {
        $this->assertTrue(
            $this->model->delete(
                $this->trajetId,
                $this->employeId
            )
        );

        $this->assertNull(
            $this->model->getOwnedTrajet(
                $this->trajetId,
                $this->employeId
            )
        );
    }

    /**
     * Interdit la suppression par un autre employe.
     */
    public function testCannotDeleteOtherTrajet(): void
    {
        $this->assertFalse(
            $this->model->delete(
                $this->trajetId,
                $this->autreEmployeId
            )
        );

        $this->assertNotNull(
            $this->model->getOwnedTrajet(
                $this->trajetId,
                $this->employeId
            )
        );
    }

    /**
     * Verifie le filtrage des trajets complets.
     */
    public function testFullTrajetIsHidden(): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE trajets
            SET places_disponibles = 0
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $this->trajetId
        ]);

        $trajets = $this->model->getAvailableTrajets();

        $this->assertNotContains(
            $this->trajetId,
            array_map(
                'intval',
                array_column($trajets, 'id')
            )
        );

        $this->assertNull(
            $this->model->getTrajetById(
                $this->trajetId
            )
        );
    }

    /**
     * Verifie le filtrage des trajets passes.
     */
    public function testPastTrajetIsHidden(): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE trajets
            SET date_depart = DATE_SUB(NOW(), INTERVAL 2 DAY),
                date_arrivee = DATE_SUB(NOW(), INTERVAL 1 DAY)
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $this->trajetId
        ]);

        $trajets = $this->model->getAvailableTrajets();

        $this->assertNotContains(
            $this->trajetId,
            array_map(
                'intval',
                array_column($trajets, 'id')
            )
        );

        $this->assertNull(
            $this->model->getTrajetById(
                $this->trajetId
            )
        );
    }

    /**
     * Verifie la liste administrative.
     */
    public function testAdminGetAllTrajets(): void
    {
        $trajets = $this->model->getAll();

        $this->assertContains(
            $this->trajetId,
            array_map(
                'intval',
                array_column($trajets, 'id')
            )
        );

        $stmt = $this->pdo->prepare("
            UPDATE trajets
            SET places_disponibles = 0
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $this->trajetId
        ]);

        $trajets = $this->model->getAll();

        $this->assertContains(
            $this->trajetId,
            array_map(
                'intval',
                array_column($trajets, 'id')
            )
        );

        $statuts = array_column(
            $trajets,
            'statut',
            'id'
        );

        $this->assertSame(
            'complet',
            $statuts[$this->trajetId]
        );
    }

    /**
     * Verifie la suppression administrative.
     */
    public function testAdminDeleteTrajet(): void
    {
        $this->assertTrue(
            $this->model->deleteByAdmin(
                $this->trajetId
            )
        );

        $this->assertNull(
            $this->model->getOwnedTrajet(
                $this->trajetId,
                $this->employeId
            )
        );
    }
}