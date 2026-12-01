<?php

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administration - Touche pas au klaxon</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="container py-3">

        <nav class="navbar bg-light border rounded px-3">

            <a class="navbar-brand fw-bold" href="/">
                Touche pas au klaxon
            </a>

            <a href="/" class="btn btn-dark">
                Retour à l'accueil
            </a>

        </nav>

    </header>

    <main class="container flex-grow-1 mt-4">

        <h1 class="h3 mb-2">
            Espace administrateur
        </h1>

        <p class="text-secondary mb-4">
            Bienvenue, <?= htmlspecialchars($user['prenom']) ?>.
            Gérez les données de l'application.
        </p>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card h-100">

                    <div class="card-header bg-dark text-white">
                        Employés
                    </div>

                    <div class="card-body d-flex flex-column">

                        <h2 class="h5">
                            Liste des employés
                        </h2>

                        <p class="text-secondary">
                            Consultez les informations des employés.
                        </p>

                        <a href="/admin/employes"
                           class="btn btn-dark mt-auto">
                            Voir les employés
                        </a>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card h-100">

                    <div class="card-header bg-dark text-white">
                        Agences
                    </div>

                    <div class="card-body d-flex flex-column">

                        <h2 class="h5">
                            Gestion des agences
                        </h2>

                        <p class="text-secondary">
                            Ajoutez, modifiez ou supprimez les agences.
                        </p>

                        <a href="/admin/agences"
                           class="btn btn-dark mt-auto">
                            Gérer les agences
                        </a>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card h-100">

                    <div class="card-header bg-dark text-white">
                        Trajets
                    </div>

                    <div class="card-body d-flex flex-column">

                        <h2 class="h5">
                            Gestion des trajets
                        </h2>

                        <p class="text-secondary">
                            Consultez et supprimez les trajets.
                        </p>

                        <a href="/admin/trajets"
                           class="btn btn-dark mt-auto">
                            Gérer les trajets
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <footer class="text-center py-3 mt-auto">
        &copy; <?= date('Y') ?> - Touche pas au klaxon
    </footer>

</body>
</html>