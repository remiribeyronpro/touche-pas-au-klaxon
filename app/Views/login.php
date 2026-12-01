<?php

declare(strict_types=1);

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Connexion - Touche pas au klaxon</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="d-flex flex-column min-vh-100">

    <div class="container">

        <nav class="navbar bg-light border rounded mt-3 px-3">
            <a class="navbar-brand fw-bold" href="/">
                Touche pas au klaxon
            </a>

            <a href="/" class="btn btn-dark">
                Accueil
            </a>
        </nav>

        <main class="row justify-content-center mt-5">

            <div class="col-md-6 col-lg-5">

                <h1 class="h3 mb-4 text-center">
                    Connexion
                </h1>

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="/login">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Adresse e-mail
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            autocomplete="username"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Mot de passe
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-dark w-100"
                    >
                        Se connecter
                    </button>

                </form>

            </div>

        </main>

    </div>

    <footer class="mt-auto text-center py-3">
        © <?= date('Y') ?> - Touche pas au klaxon
    </footer>

</body>
</html>