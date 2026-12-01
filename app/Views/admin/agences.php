<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des agences - Touche pas au klaxon</title>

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

        <?php if (isset($_SESSION['success'])): ?>

            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>

            <?php unset($_SESSION['success']); ?>

        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>

            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>

            <?php unset($_SESSION['error']); ?>

        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>

                <h1 class="h3">
                    Gestion des agences
                </h1>

                <p class="text-secondary mb-0">
                    Ajoutez, modifiez ou supprimez les agences de l'entreprise.
                </p>

            </div>

            <a href="/admin/agences/create" class="btn btn-success">
                Ajouter une agence
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-striped table-bordered text-center align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>Identifiant</th>
                        <th>Ville</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($agences)): ?>

                        <tr>
                            <td colspan="3">
                                Aucune agence disponible.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($agences as $agence): ?>

                            <tr>

                                <td>
                                    <?= (int) $agence['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($agence['ville']) ?>
                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2 flex-wrap">

                                        <a
                                            href="/admin/agences/edit?id=<?= (int) $agence['id'] ?>"
                                            class="btn btn-sm btn-warning"
                                        >
                                            Modifier
                                        </a>

                                        <form
                                            method="POST"
                                            action="/admin/agences/delete"
                                            class="m-0"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette agence ?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $agence['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger"
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    </div>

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