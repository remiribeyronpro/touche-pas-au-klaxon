<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Trajet;
use App\Models\Agence;
use DateTimeImmutable;

class TrajetController
{
    /**
     * Affiche les détails d'un trajet.
     */
    public function details(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            return;
        }

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id <= 0) {
            http_response_code(400);
            echo 'Identifiant de trajet invalide.';
            return;
        }

        $model = new Trajet();
        $trajet = $model->getTrajetById($id);

        if ($trajet === null) {
            http_response_code(404);
            echo 'Trajet introuvable ou indisponible.';
            return;
        }

        require __DIR__ . '/../Views/trajet_details.php';
    }

    /**
     * Affiche le formulaire et enregistre un trajet.
     */
    public function create(): void
    {
        $this->requireLogin();

        $method = $_SERVER['REQUEST_METHOD'];

        if (!in_array($method, ['GET', 'POST'], true)) {
            http_response_code(405);
            return;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        $agenceModel = new Agence();
        $agences = $agenceModel->getAll();

        $error = null;

        if ($method === 'POST') {

            $this->verifyCsrf();

            $agenceDepartId = filter_input(
                INPUT_POST,
                'agence_depart_id',
                FILTER_VALIDATE_INT
            );

            $agenceArriveeId = filter_input(
                INPUT_POST,
                'agence_arrivee_id',
                FILTER_VALIDATE_INT
            );

            $placesTotales = filter_input(
                INPUT_POST,
                'places_totales',
                FILTER_VALIDATE_INT
            );

            $dateDepart = $_POST['date_depart'] ?? '';
            $dateArrivee = $_POST['date_arrivee'] ?? '';

            $depart = $this->parseDate($dateDepart);
            $arrivee = $this->parseDate($dateArrivee);

            if (
                !$agenceDepartId
                || !$agenceArriveeId
                || !$placesTotales
                || !$depart
                || !$arrivee
            ) {
                $error = 'Veuillez remplir correctement tous les champs.';

            } elseif (
                !$agenceModel->exists($agenceDepartId)
                || !$agenceModel->exists($agenceArriveeId)
            ) {
                $error = 'Une agence sélectionnée est invalide.';

            } elseif ($agenceDepartId === $agenceArriveeId) {

                $error = 'Les agences de départ et d’arrivée doivent être différentes.';

            } elseif ($depart <= new DateTimeImmutable()) {

                $error = 'La date de départ doit être dans le futur.';

            } elseif ($arrivee <= $depart) {

                $error = 'La date d’arrivée doit être postérieure à la date de départ.';

            } elseif ($placesTotales < 1 || $placesTotales > 8) {

                $error = 'Le nombre de places doit être compris entre 1 et 8.';

            } else {

                $model = new Trajet();

                $success = $model->create(
                    (int) $_SESSION['user']['id'],
                    $agenceDepartId,
                    $agenceArriveeId,
                    $depart->format('Y-m-d H:i:s'),
                    $arrivee->format('Y-m-d H:i:s'),
                    $placesTotales
                );

                if ($success) {

                    $_SESSION['success'] =
                        'Votre trajet a bien été enregistré.';

                    header('Location: /');
                    exit;
                }

                $error = 'Impossible d’enregistrer le trajet.';
            }
        }

        require __DIR__ . '/../Views/trajet_create.php';
    }

    /**
     * Affiche et traite la modification d'un trajet.
     */
    public function edit(): void
    {
        $this->requireLogin();

        $method = $_SERVER['REQUEST_METHOD'];

        if (!in_array($method, ['GET', 'POST'], true)) {
            http_response_code(405);
            return;
        }

        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

        if ($method === 'POST') {
            $this->verifyCsrf();
        }

        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id || $id <= 0) {
            http_response_code(400);
            echo 'Identifiant de trajet invalide.';
            return;
        }

        $employeId = (int) $_SESSION['user']['id'];

        $model = new Trajet();

        $trajet = $model->getOwnedTrajet(
            $id,
            $employeId
        );

        if ($trajet === null) {
            http_response_code(404);
            echo 'Trajet introuvable ou accès non autorisé.';
            return;
        }

        $agenceModel = new Agence();
        $agences = $agenceModel->getAll();

        $error = null;

        if ($method === 'POST') {

            $agenceDepartId = filter_input(
                INPUT_POST,
                'agence_depart_id',
                FILTER_VALIDATE_INT
            );

            $agenceArriveeId = filter_input(
                INPUT_POST,
                'agence_arrivee_id',
                FILTER_VALIDATE_INT
            );

            $placesTotales = filter_input(
                INPUT_POST,
                'places_totales',
                FILTER_VALIDATE_INT
            );

            $depart = $this->parseDate(
                $_POST['date_depart'] ?? ''
            );

            $arrivee = $this->parseDate(
                $_POST['date_arrivee'] ?? ''
            );

            $placesOccupees =
                (int) $trajet['places_totales']
                - (int) $trajet['places_disponibles'];

            if (
                !$agenceDepartId
                || !$agenceArriveeId
                || !$placesTotales
                || !$depart
                || !$arrivee
            ) {
                $error = 'Veuillez remplir correctement tous les champs.';

            } elseif (
                !$agenceModel->exists($agenceDepartId)
                || !$agenceModel->exists($agenceArriveeId)
            ) {
                $error = 'Une agence sélectionnée est invalide.';

            } elseif ($agenceDepartId === $agenceArriveeId) {

                $error = 'Les agences de départ et d’arrivée doivent être différentes.';

            } elseif ($depart <= new DateTimeImmutable()) {

                $error = 'La date de départ doit être dans le futur.';

            } elseif ($arrivee <= $depart) {

                $error = 'La date d’arrivée doit être postérieure au départ.';

            } elseif ($placesTotales < 1 || $placesTotales > 8) {

                $error = 'Le nombre de places doit être compris entre 1 et 8.';

            } elseif ($placesTotales < $placesOccupees) {

                $error = 'Le nombre de places ne peut pas être inférieur aux places déjà occupées.';

            } else {

                $dateDepart = $depart->format('Y-m-d H:i:s');
                $dateArrivee = $arrivee->format('Y-m-d H:i:s');

                $unchanged =
                    (int) $trajet['agence_depart_id'] === $agenceDepartId
                    && (int) $trajet['agence_arrivee_id'] === $agenceArriveeId
                    && $trajet['date_depart'] === $dateDepart
                    && $trajet['date_arrivee'] === $dateArrivee
                    && (int) $trajet['places_totales'] === $placesTotales;

                if ($unchanged) {

                    $_SESSION['success'] =
                        'Aucune modification nécessaire.';

                    header('Location: /');
                    exit;
                }

                $success = $model->update(
                    $id,
                    $employeId,
                    $agenceDepartId,
                    $agenceArriveeId,
                    $dateDepart,
                    $dateArrivee,
                    $placesTotales
                );

                if ($success) {

                    $_SESSION['success'] =
                        'Votre trajet a bien été modifié.';

                    header('Location: /');
                    exit;
                }

                $error = 'Impossible de modifier le trajet.';
            }
        }

        require __DIR__ . '/../Views/trajet_edit.php';
    }

    /**
     * Supprime un trajet appartenant à l'utilisateur.
     */
    public function delete(): void
    {
        $this->requireLogin();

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

        if (!$id || $id <= 0) {
            http_response_code(400);
            echo 'Identifiant de trajet invalide.';
            return;
        }

        $employeId = (int) $_SESSION['user']['id'];

        $model = new Trajet();

        $success = $model->delete(
            $id,
            $employeId
        );

        if (!$success) {
            http_response_code(404);
            echo 'Trajet introuvable ou accès non autorisé.';
            return;
        }

        $_SESSION['success'] =
            'Votre trajet a bien été supprimé.';

        header('Location: /');
        exit;
    }

    /**
     * Vérifie que l'utilisateur est connecté.
     */
    private function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * Vérifie le jeton de sécurité CSRF.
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
     * Vérifie et convertit une date du formulaire.
     */
    private function parseDate(mixed $value): ?DateTimeImmutable
    {
        if (!is_string($value)) {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $value
        );

        if (
            $date === false
            || $date->format('Y-m-d\TH:i') !== $value
        ) {
            return null;
        }

        return $date;
    }
}