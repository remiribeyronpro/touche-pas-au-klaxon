<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Trajet;

/**
 * Contrôleur de la page d'accueil.
 */
class HomeController
{
    /**
     * Affiche la liste des trajets disponibles.
     */
    public function index(): void
    {
        $model = new Trajet();
        $trajets = $model->getAvailableTrajets();

        require __DIR__ . '/../Views/home.php';
    }
}