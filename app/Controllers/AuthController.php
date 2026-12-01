<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Employe;

class AuthController
{
    private function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';

        return isset($_SESSION['csrf_token'])
            && is_string($token)
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public function login(): void
    {
        $error = null;

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!$this->verifyCsrf()) {
                http_response_code(403);
                exit('Requête non autorisée.');
            }

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $email = is_string($email) ? trim($email) : '';
            $password = is_string($password) ? $password : '';

            if ($email === '' || $password === '') {

                $error = 'Veuillez remplir tous les champs.';

            } else {

                $model = new Employe();

                $employe = $model->authenticate(
                    $email,
                    $password
                );

                if ($employe !== null) {

                    session_regenerate_id(true);

                    $_SESSION['user'] = [
                        'id' => $employe['id'],
                        'nom' => $employe['nom'],
                        'prenom' => $employe['prenom'],
                        'email' => $employe['email'],
                        'role' => $employe['role']
                    ];

                    $_SESSION['csrf_token'] =
                        bin2hex(random_bytes(32));

                    header('Location: /');
                    exit;
                }

                $error = 'Email ou mot de passe incorrect.';
            }
        }

        require __DIR__ . '/../Views/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (!$this->verifyCsrf()) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: /');
        exit;
    }
}