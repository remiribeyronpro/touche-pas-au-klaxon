<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Employe;
use App\Models\Agence;
use App\Models\Trajet;

class AdminController
{
    /**
     * Vérifie les droits administrateur.
     */
    private function requireAdmin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            exit('Accès interdit.');
        }
    }

    /**
     * Vérifie le jeton CSRF.
     */
    private function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !isset($_SESSION['csrf_token'])
            || !is_string($token)
            || !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }
    }

    /**
     * Affiche le tableau de bord administrateur.
     */
    public function dashboard(): void
    {
        $this->requireAdmin();

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    /**
     * Affiche la liste des employés.
     */
    public function employes(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            return;
        }

        $model = new Employe();

        $employes = $model->getAll();

        require __DIR__ . '/../Views/admin/employes.php';
    }

    /**
     * Affiche la liste des agences.
     */
    public function agences(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            return;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        $model = new Agence();

        $agences = $model->getAll();

        require __DIR__ . '/../Views/admin/agences.php';
    }

    /**
     * Ajoute une nouvelle agence.
     */
    public function agenceCreate(): void
    {
        $this->requireAdmin();

        $method = $_SERVER['REQUEST_METHOD'];

        if (!in_array($method, ['GET', 'POST'], true)) {
            http_response_code(405);
            return;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        $model = new Agence();

        $error = null;
        $ville = '';

        if ($method === 'POST') {

            $this->verifyCsrf();

            $value = $_POST['ville'] ?? '';
            $ville = is_string($value) ? trim($value) : '';

            if ($ville === '') {

                $error = 'Veuillez renseigner une ville.';

            } elseif (mb_strlen($ville) > 100) {

                $error = 'Le nom de la ville est trop long.';

            } elseif ($model->villeExists($ville)) {

                $error = 'Cette agence existe déjà.';

            } elseif ($model->create($ville)) {

                $_SESSION['success'] =
                    'L’agence a bien été ajoutée.';

                header('Location: /admin/agences');
                exit;

            } else {

                $error = 'Impossible d’ajouter cette agence.';
            }
        }

        require __DIR__ . '/../Views/admin/agence_create.php';
    }

    /**
     * Modifie une agence existante.
     */
    public function agenceEdit(): void
    {
        $this->requireAdmin();

        $method = $_SERVER['REQUEST_METHOD'];

        if (!in_array($method, ['GET', 'POST'], true)) {
            http_response_code(405);
            return;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id <= 0) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        $model = new Agence();

        $agence = $model->findById($id);

        if ($agence === null) {
            http_response_code(404);
            exit('Agence introuvable.');
        }

        $error = null;
        $ville = $agence['ville'];

        if ($method === 'POST') {

            $this->verifyCsrf();

            $value = $_POST['ville'] ?? '';
            $ville = is_string($value) ? trim($value) : '';

            if ($ville === '') {

                $error = 'Veuillez renseigner une ville.';

            } elseif (mb_strlen($ville) > 100) {

                $error = 'Le nom de la ville est trop long.';

            } elseif ($model->villeExists($ville, $id)) {

                $error = 'Cette agence existe déjà.';

            } elseif ($model->update($id, $ville)) {

                $_SESSION['success'] =
                    'L’agence a bien été modifiée.';

                header('Location: /admin/agences');
                exit;

            } else {

                $error = 'Impossible de modifier cette agence.';
            }
        }

        require __DIR__ . '/../Views/admin/agence_edit.php';
    }

    /**
     * Supprime une agence non utilisée.
     */
    public function agenceDelete(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $this->verifyCsrf();

        $id = filter_input(
            INPUT_POST,
            'id',
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id <= 0) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        $model = new Agence();

        if (!$model->exists($id)) {

            $_SESSION['error'] = 'Agence introuvable.';

        } elseif ($model->isUsed($id)) {

            $_SESSION['error'] =
                'Impossible de supprimer cette agence : '
                . 'elle est associée à un ou plusieurs trajets.';

        } elseif ($model->delete($id)) {

            $_SESSION['success'] =
                'L’agence a bien été supprimée.';

        } else {

            $_SESSION['error'] =
                'Impossible de supprimer cette agence.';
        }

        header('Location: /admin/agences');
        exit;
    }

        /**
     * Affiche tous les trajets dans l'administration.
     */
    public function trajets(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            return;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        $model = new Trajet();

        $trajets = $model->getAll();

        require __DIR__ . '/../Views/admin/trajets.php';
    }

    /**
     * Supprime un trajet depuis l'administration.
     */
    public function trajetDelete(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $this->verifyCsrf();

        $id = filter_input(
            INPUT_POST,
            'id',
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id <= 0) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        $model = new Trajet();

        if ($model->deleteByAdmin($id)) {

            $_SESSION['success'] =
                'Le trajet a bien été supprimé.';

        } else {

            $_SESSION['error'] =
                'Impossible de supprimer ce trajet.';
        }

        header('Location: /admin/trajets');
        exit;
    }
}