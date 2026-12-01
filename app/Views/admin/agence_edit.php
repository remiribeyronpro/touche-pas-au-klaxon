<?php

/**
 * @var array<string, mixed> $agence
 * @var string $ville
 * @var string|null $error
 */

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier une agence - Touche pas au klaxon</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <header class="container py-3">

        <nav class="navbar bg-light border rounded px-3">

            <a class="navbar-brand fw-bold" href="/">
                Touche pas au klaxon
            </a>

            <a href="/admin/agences" class="btn btn-dark">
                Retour aux agences
            </a>

        </nav>

    </header>

    <main class="container flex-grow-1 mt-4">

        <div class="row justify-content-center">

            <div class="col-md-8 col-lg-6">

                <h1 class="h3 mb-4">
                    Modifier une agence
                </h1>

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <div class="card">

                    <div class="card-header bg-dark text-white">
                        Informations de l'agence
                    </div>

                    <div class="card-body">

                        <form
                            method="POST"
                            action="/admin/agences/edit?id=<?= (int) $agence['id'] ?>"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>"
                            >

                            <div class="mb-3">

                                <label for="identifiant" class="form-label">
                                    Identifiant de l'agence
                                </label>

                                <input
                                    type="text"
                                    id="identifiant"
                                    class="form-control"
                                    value="<?= (int) $agence['id'] ?>"
                                    readonly
                                >

                            </div>

                            <div class="mb-4">

                                <label for="ville" class="form-label">
                                    Nom de la ville
                                </label>

                                <input
                                    type="text"
                                    id="ville"
                                    name="ville"
                                    class="form-control"
                                    value="<?= htmlspecialchars($ville) ?>"
                                    maxlength="100"
                                    required
                                >

                            </div>

                            <div class="d-flex justify-content-between">

                                <a
                                    href="/admin/agences"
                                    class="btn btn-outline-dark"
                                >
                                    Annuler
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-warning"
                                >
                                    Enregistrer les modifications
                                </button>

                            </div>

                        </form>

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