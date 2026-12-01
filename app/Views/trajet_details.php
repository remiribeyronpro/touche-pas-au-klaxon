<?php

/**
 * @var array<string, mixed> $trajet
 */

?>
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Détails du trajet - Touche pas au klaxon</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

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

        <h1 class="h3 mb-4">
            Détails du trajet
        </h1>

        <div class="row g-4">

            <div class="col-md-7">

                <div class="card h-100">

                    <div class="card-header bg-dark text-white">
                        Informations du trajet
                    </div>

                    <div class="card-body">

                        <h2 class="h4 mb-4">

                            <?= htmlspecialchars($trajet['depart']) ?>

                            &rarr;

                            <?= htmlspecialchars($trajet['destination']) ?>

                        </h2>

                        <p>
                            <strong>Agence de départ :</strong>
                            <?= htmlspecialchars($trajet['depart']) ?>
                        </p>

                        <p>
                            <strong>Date et heure de départ :</strong>

                            <?= date(
                                'd/m/Y à H:i',
                                strtotime($trajet['date_depart'])
                            ) ?>
                        </p>

                        <hr>

                        <p>
                            <strong>Agence d'arrivée :</strong>
                            <?= htmlspecialchars($trajet['destination']) ?>
                        </p>

                        <p>
                            <strong>Date et heure d'arrivée :</strong>

                            <?= date(
                                'd/m/Y à H:i',
                                strtotime($trajet['date_arrivee'])
                            ) ?>
                        </p>

                        <hr>

                        <p>
                            <strong>Nombre total de places :</strong>
                            <?= (int) $trajet['places_totales'] ?>
                        </p>

                        <p class="mb-0">

                            <strong>Places disponibles :</strong>

                            <span class="badge text-bg-success">

                                <?= (int) $trajet['places_disponibles'] ?>

                            </span>

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-5">

                <div class="card h-100">

                    <div class="card-header bg-dark text-white">
                        Coordonnées du conducteur
                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Nom :</strong>
                            <?= htmlspecialchars($trajet['nom']) ?>
                        </p>

                        <p>
                            <strong>Prénom :</strong>
                            <?= htmlspecialchars($trajet['prenom']) ?>
                        </p>

                        <p>
                            <strong>Téléphone :</strong>
                            <?= htmlspecialchars($trajet['telephone']) ?>
                        </p>

                        <p>
                            <strong>Adresse e-mail :</strong>
                            <?= htmlspecialchars($trajet['email']) ?>
                        </p>

                        <hr>

                        <a
                            href="mailto:<?= htmlspecialchars($trajet['email']) ?>"
                            class="btn btn-success w-100"
                        >
                            Contacter le conducteur
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <a href="/" class="btn btn-outline-dark mt-4">
            Retour aux trajets
        </a>

    </main>

    <footer class="text-center py-3 mt-auto">

        &copy; <?= date('Y') ?> - Touche pas au klaxon

    </footer>

</body>

</html>