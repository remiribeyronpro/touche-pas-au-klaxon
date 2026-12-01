<?php

$user = $_SESSION['user'] ?? null;
$isConnected = $user !== null;
$isAdmin = $isConnected && $user['role'] === 'admin';

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Touche pas au klaxon</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="container py-3">

        <nav class="navbar bg-light border rounded px-3 gap-3">

            <a class="navbar-brand fw-bold" href="/">
                Touche pas au klaxon
            </a>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <?php if ($isConnected): ?>

                    <span class="fw-semibold">
                        <?= htmlspecialchars($user['prenom']) ?>
                        <?= htmlspecialchars($user['nom']) ?>
                    </span>

                    <?php if ($isAdmin): ?>

                        <a href="/admin" class="btn btn-outline-dark">
                            Administration
                        </a>

                    <?php endif; ?>

                    <a href="/trajets/creer" class="btn btn-success">
                        Proposer un trajet
                    </a>

                    <form method="POST" action="/logout" class="m-0">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>"
                        >

                        <button type="submit" class="btn btn-dark">
                            Déconnexion
                        </button>

                    </form>

                <?php else: ?>

                    <a href="/login" class="btn btn-dark">
                        Connexion
                    </a>

                <?php endif; ?>

            </div>

        </nav>

    </header>

    <main class="container flex-grow-1 mt-4">

        <?php if (!empty($success)): ?>

            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>

        <?php if (!empty($error)): ?>

            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <?php if ($isConnected): ?>

            <h2 class="h4 mb-2">
                Bienvenue, <?= htmlspecialchars($user['prenom']) ?> !
            </h2>

            <p class="text-secondary mb-4">
                Consultez les trajets disponibles ou proposez votre propre trajet.
            </p>

            <h3 class="h5 mb-3">
                Trajets disponibles
            </h3>

        <?php else: ?>

            <h2 class="h4 mb-3">
                Pour obtenir plus d'informations sur un trajet,
                veuillez vous connecter
            </h2>

        <?php endif; ?>

        <div class="table-responsive">

            <table class="table table-striped table-bordered text-center align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>Départ</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Places</th>

                        <?php if ($isConnected): ?>

                            <th>Actions</th>

                        <?php endif; ?>

                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($trajets)): ?>

                        <tr>

                            <td colspan="<?= $isConnected ? 8 : 7 ?>">
                                Aucun trajet disponible.
                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($trajets as $trajet): ?>

                            <?php

                            $isOwner = $isConnected
                                && (int) $user['id'] === (int) $trajet['employe_id'];

                            ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($trajet['depart']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y', strtotime($trajet['date_depart'])) ?>
                                </td>

                                <td>
                                    <?= date('H:i', strtotime($trajet['date_depart'])) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($trajet['destination']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y', strtotime($trajet['date_arrivee'])) ?>
                                </td>

                                <td>
                                    <?= date('H:i', strtotime($trajet['date_arrivee'])) ?>
                                </td>

                                <td>
                                    <?= (int) $trajet['places_disponibles'] ?>
                                </td>

                                <?php if ($isConnected): ?>

                                    <td>

                                        <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">

                                            <a
                                                href="/trajets/details?id=<?= (int) $trajet['id'] ?>"
                                                class="btn btn-sm btn-outline-dark"
                                            >
                                                Détails
                                            </a>

                                            <?php if ($isOwner): ?>

                                                <a
                                                    href="/trajets/edit?id=<?= (int) $trajet['id'] ?>"
                                                    class="btn btn-sm btn-warning"
                                                >
                                                    Modifier
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="/trajets/delete?id=<?= (int) $trajet['id'] ?>"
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
                                                        class="btn btn-sm btn-danger"
                                                    >
                                                        Supprimer
                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                <?php endif; ?>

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