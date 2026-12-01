<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Database;
use App\Models\Agence;
use PDO;
use PHPUnit\Framework\TestCase;

class AgenceTest extends TestCase
{
    private PDO $pdo;
    private Agence $model;
    private int $agenceId;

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

        $this->model = new Agence();

        $this->model->create('Ville Test');

        $this->agenceId = (int) $this->pdo->lastInsertId();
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

    /**
     * Verifie la liste des agences.
     */
    public function testGetAllAgences(): void
    {
        $agences = $this->model->getAll();

        $this->assertNotEmpty($agences);

        $this->assertContains(
            'Ville Test',
            array_column($agences, 'ville')
        );
    }

    /**
     * Verifie qu'une agence existe.
     */
    public function testAgenceExists(): void
    {
        $this->assertTrue(
            $this->model->exists($this->agenceId)
        );

        $this->assertFalse(
            $this->model->exists(0)
        );
    }

    /**
     * Recherche une agence par son identifiant.
     */
    public function testFindById(): void
    {
        $agence = $this->model->findById(
            $this->agenceId
        );

        $this->assertNotNull($agence);

        $this->assertSame(
            'Ville Test',
            $agence['ville']
        );
    }

    /**
     * Recherche une agence inexistante.
     */
    public function testFindUnknownAgence(): void
    {
        $this->assertNull(
            $this->model->findById(0)
        );
    }

    /**
     * Verifie la detection des doublons.
     */
    public function testVilleExists(): void
    {
        $this->assertTrue(
            $this->model->villeExists('Ville Test')
        );

        $this->assertFalse(
            $this->model->villeExists('Ville Inconnue')
        );

        $this->assertFalse(
            $this->model->villeExists(
                'Ville Test',
                $this->agenceId
            )
        );
    }

    /**
     * Verifie la creation d'une agence.
     */
    public function testCreateAgence(): void
    {
        $this->assertTrue(
            $this->model->create('Nouvelle Ville')
        );

        $this->assertTrue(
            $this->model->villeExists('Nouvelle Ville')
        );
    }

    /**
     * Verifie la modification d'une agence.
     */
    public function testUpdateAgence(): void
    {
        $this->assertTrue(
            $this->model->update(
                $this->agenceId,
                'Ville Modifiee'
            )
        );

        $agence = $this->model->findById(
            $this->agenceId
        );

        $this->assertNotNull($agence);

        $this->assertSame(
            'Ville Modifiee',
            $agence['ville']
        );
    }

    /**
     * Verifie qu'une agence libre n'est pas utilisee.
     */
    public function testAgenceIsNotUsed(): void
    {
        $this->assertFalse(
            $this->model->isUsed($this->agenceId)
        );
    }

    /**
     * Verifie la suppression d'une agence libre.
     */
    public function testDeleteAgence(): void
    {
        $this->assertTrue(
            $this->model->delete($this->agenceId)
        );

        $this->assertFalse(
            $this->model->exists($this->agenceId)
        );
    }

    /**
     * Verifie la protection d'une agence utilisee.
     */
    public function testCannotDeleteUsedAgence(): void
    {
        $this->model->create('Ville Destination');

        $destinationId = (int) $this->pdo->lastInsertId();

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
            'email' => 'conducteur@test.local',
            'mot_de_passe' => password_hash(
                'TestPassword123!',
                PASSWORD_DEFAULT
            ),
            'role' => 'utilisateur'
        ]);

        $employeId = (int) $this->pdo->lastInsertId();

        $stmt = $this->pdo->prepare("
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
                :depart,
                :destination,
                DATE_ADD(NOW(), INTERVAL 1 DAY),
                DATE_ADD(NOW(), INTERVAL 2 DAY),
                4,
                4
            )
        ");

        $stmt->execute([
            'employe_id' => $employeId,
            'depart' => $this->agenceId,
            'destination' => $destinationId
        ]);

        $this->assertTrue(
            $this->model->isUsed($this->agenceId)
        );

        $this->assertTrue(
            $this->model->isUsed($destinationId)
        );

        $this->assertFalse(
            $this->model->delete($this->agenceId)
        );

        $this->assertFalse(
            $this->model->delete($destinationId)
        );

        $this->assertTrue(
            $this->model->exists($this->agenceId)
        );

        $this->assertTrue(
            $this->model->exists($destinationId)
        );
    }
}