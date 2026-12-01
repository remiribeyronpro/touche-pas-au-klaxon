<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Liste des employés - Touche pas au klaxon</title>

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

        <h1 class="h3 mb-2">
            Liste des employés
        </h1>

        <p class="text-secondary mb-4">
            Consultez les informations des employés de l'entreprise.
        </p>

        <div class="table-responsive">

            <table class="table table-striped table-bordered text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Adresse e-mail</th>
                        <th>Rôle</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($employes)): ?>

                        <tr>
                            <td colspan="5">
                                Aucun employé enregistré.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($employes as $employe): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($employe['nom']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($employe['prenom']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($employe['telephone'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($employe['email']) ?>
                                </td>

                                <td>

                                    <?php if ($employe['role'] === 'admin'): ?>

                                        <span class="badge bg-dark">
                                            Administrateur
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Utilisateur
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="text-secondary">
            Nombre total de comptes : <?= count($employes) ?>
        </p>

    </main>

    <footer class="text-center py-3 mt-auto">
        &copy; <?= date('Y') ?> - Touche pas au klaxon
    </footer>

</body>
</html>