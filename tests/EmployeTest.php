<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Database;
use App\Models\Employe;
use PDO;
use PHPUnit\Framework\TestCase;

class EmployeTest extends TestCase
{
    private PDO $pdo;
    private Employe $model;

    private string $email = 'employe@test.local';
    private string $password = 'TestPassword123!';

    protected function setUp(): void
    {
        $this->pdo = Database::getConnection();

        // Verification de la base utilisee.
        $database = $this->pdo
            ->query('SELECT DATABASE()')
            ->fetchColumn();

        $this->assertSame(
            'touche_pas_au_klaxon_test',
            $database
        );

        // Debut de la transaction.
        $this->pdo->beginTransaction();

        $sql = "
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
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'nom' => 'Test',
            'prenom' => 'Employe',
            'telephone' => '0600000000',
            'email' => $this->email,
            'mot_de_passe' => password_hash(
                $this->password,
                PASSWORD_DEFAULT
            ),
            'role' => 'utilisateur'
        ]);

        $this->model = new Employe();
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
     * Recherche un employe existant.
     */
    public function testFindByEmail(): void
    {
        $employe = $this->model->findByEmail(
            $this->email
        );

        $this->assertNotNull($employe);
        $this->assertSame(
            $this->email,
            $employe['email']
        );
        $this->assertSame('Test', $employe['nom']);
    }

    /**
     * Recherche un employe inexistant.
     */
    public function testFindUnknownEmail(): void
    {
        $employe = $this->model->findByEmail(
            'inconnu@test.local'
        );

        $this->assertNull($employe);
    }

    /**
     * Authentification avec des identifiants valides.
     */
    public function testSuccessfulAuthentication(): void
    {
        $employe = $this->model->authenticate(
            $this->email,
            $this->password
        );

        $this->assertNotNull($employe);

        $this->assertSame(
            $this->email,
            $employe['email']
        );

        $this->assertSame(
            'utilisateur',
            $employe['role']
        );

        $this->assertArrayNotHasKey(
            'mot_de_passe',
            $employe
        );
    }

    /**
     * Refuse un mot de passe incorrect.
     */
    public function testInvalidPassword(): void
    {
        $employe = $this->model->authenticate(
            $this->email,
            'MauvaisMotDePasse'
        );

        $this->assertNull($employe);
    }

    /**
     * Refuse une adresse e-mail inconnue.
     */
    public function testUnknownUserAuthentication(): void
    {
        $employe = $this->model->authenticate(
            'inconnu@test.local',
            $this->password
        );

        $this->assertNull($employe);
    }

    /**
     * Verifie la liste des employes.
     */
    public function testGetAllEmployees(): void
    {
        $employes = $this->model->getAll();

        $this->assertNotEmpty($employes);

        $emails = array_column(
            $employes,
            'email'
        );

        $this->assertContains(
            $this->email,
            $emails
        );

        foreach ($employes as $employe) {
            $this->assertArrayNotHasKey(
                'mot_de_passe',
                $employe
            );
        }
    }
}