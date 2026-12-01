<?php

/**
 * @var array<string, mixed> $trajet
 * @var array<int, array<string, mixed>> $agences
 * @var string|null $error
 */

$agenceDepart = $_POST['agence_depart_id']
    ?? $trajet['agence_depart_id'];

$agenceArrivee = $_POST['agence_arrivee_id']
    ?? $trajet['agence_arrivee_id'];

$dateDepart = $_POST['date_depart']
    ?? date('Y-m-d\TH:i', strtotime($trajet['date_depart']));

$dateArrivee = $_POST['date_arrivee']
    ?? date('Y-m-d\TH:i', strtotime($trajet['date_arrivee']));

$places = $_POST['places_totales']
    ?? $trajet['places_totales'];

$placesOccupees = (int) $trajet['places_totales']
    - (int) $trajet['places_disponibles'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Modifier un trajet - Touche pas au klaxon</title>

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

        <div class="row justify-content-center">

            <div class="col-md-9 col-lg-7">

                <h1 class="h3 mb-4">
                    Modifier un trajet
                </h1>

                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <div class="card">

                    <div class="card-header bg-dark text-white">
                        Informations du trajet
                    </div>

                    <div class="card-body">

                        <form
                            method="POST"
                            action="/trajets/edit?id=<?= (int) $trajet['id'] ?>"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                            >

                            <div class="mb-3">

                                <label for="conducteur" class="form-label">
                                    Conducteur
                                </label>

                                <input
                                    type="text"
                                    id="conducteur"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $_SESSION['user']['prenom']
                                        . ' '
                                        . $_SESSION['user']['nom']
                                    ) ?>"
                                    readonly
                                >

                            </div>

                            <div class="mb-3">

                                <label for="agence_depart_id" class="form-label">
                                    Agence de départ
                                </label>

                                <select
                                    name="agence_depart_id"
                                    id="agence_depart_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Sélectionner une agence
                                    </option>

                                    <?php foreach ($agences as $agence): ?>

                                        <option
                                            value="<?= (int) $agence['id'] ?>"
                                            <?= (int) $agenceDepart === (int) $agence['id']
                                                ? 'selected' : '' ?>
                                        >
                                            <?= htmlspecialchars($agence['ville']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label for="date_depart" class="form-label">
                                    Date et heure de départ
                                </label>

                                <input
                                    type="datetime-local"
                                    name="date_depart"
                                    id="date_depart"
                                    class="form-control"
                                    value="<?= htmlspecialchars(is_string($dateDepart) ? $dateDepart : '') ?>"
                                    required
                                >

                            </div>

                            <hr>

                            <div class="mb-3">

                                <label for="agence_arrivee_id" class="form-label">
                                    Agence d'arrivée
                                </label>

                                <select
                                    name="agence_arrivee_id"
                                    id="agence_arrivee_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Sélectionner une agence
                                    </option>

                                    <?php foreach ($agences as $agence): ?>

                                        <option
                                            value="<?= (int) $agence['id'] ?>"
                                            <?= (int) $agenceArrivee === (int) $agence['id']
                                                ? 'selected' : '' ?>
                                        >
                                            <?= htmlspecialchars($agence['ville']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label for="date_arrivee" class="form-label">
                                    Date et heure d'arrivée
                                </label>

                                <input
                                    type="datetime-local"
                                    name="date_arrivee"
                                    id="date_arrivee"
                                    class="form-control"
                                    value="<?= htmlspecialchars(is_string($dateArrivee) ? $dateArrivee : '') ?>"
                                    required
                                >

                            </div>

                            <hr>

                            <div class="mb-3">

                                <label for="places_totales" class="form-label">
                                    Nombre de places proposées
                                </label>

                                <input
                                    type="number"
                                    name="places_totales"
                                    id="places_totales"
                                    class="form-control"
                                    min="<?= max(1, $placesOccupees) ?>"
                                    max="8"
                                    value="<?= (int) $places ?>"
                                    required
                                >

                                <div class="form-text">
                                    Places déjà occupées :
                                    <?= $placesOccupees ?>
                                </div>

                            </div>

                            <div class="d-flex justify-content-between mt-4">

                                <a href="/" class="btn btn-outline-dark">
                                    Annuler
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-success"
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