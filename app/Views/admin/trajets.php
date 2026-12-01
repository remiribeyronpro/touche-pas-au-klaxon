<?php

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des trajets - Touche pas au klaxon</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="container py-3">

        <nav class="navbar bg-light border rounded px-3">

            <a class="navbar-brand fw-bold" href="/">
                Touche pas au klaxon
            </a>

            <a href="/admin" class="btn btn-dark">
                Retour à l'administration
            </a>

        </nav>

    </header>

    <main class="container flex-grow-1 mt-4">

        <?php if ($success): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <h1 class="h3 mb-2">
            Gestion des trajets
        </h1>

        <p class="text-secondary mb-4">
            Consultez et supprimez les trajets de l'entreprise.
        </p>

        <div class="table-responsive">

            <table class="table table-striped table-bordered text-center align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Conducteur</th>
                        <th>Départ</th>
                        <th>Date de départ</th>
                        <th>Destination</th>
                        <th>Date d'arrivée</th>
                        <th>Places</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($trajets)): ?>

                        <tr>
                            <td colspan="9">
                                Aucun trajet enregistré.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($trajets as $trajet): ?>

                            <tr>

                                <td>
                                    <?= (int) $trajet['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($trajet['prenom']) ?>
                                    <?= htmlspecialchars($trajet['nom']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($trajet['depart']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y H:i', strtotime($trajet['date_depart'])) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($trajet['destination']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y H:i', strtotime($trajet['date_arrivee'])) ?>
                                </td>

                                <td>
                                    <?= (int) $trajet['places_disponibles'] ?>
                                    /
                                    <?= (int) $trajet['places_totales'] ?>
                                </td>

                                <td>

                                    <?php if ($trajet['statut'] === 'passe'): ?>

                                        <span class="badge bg-secondary">
                                            Passé
                                        </span>

                                    <?php elseif ($trajet['statut'] === 'complet'): ?>

                                        <span class="badge bg-warning text-dark">
                                            Complet
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-success">
                                            Disponible
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="/admin/trajets/delete"
                                        class="m-0"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $trajet['id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                        >
                                            Supprimer
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

    <footer class="text-center py-3 mt-auto">
        &copy; <?= date('Y') ?> - Touche pas au klaxon
    </footer>

</body>
</html>