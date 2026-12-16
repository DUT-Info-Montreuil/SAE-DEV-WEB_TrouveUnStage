<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/entete_visiteur.php'; ?>

<main class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-6">
            <section class="card rounded-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Créer un compte</h1>
                    <p class="text-secondary small mb-4">Choisis ton type de compte</p>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <a class="list-group-item list-group-item-action h-100 p-3" href="index.php?action=inscriptionEtudiant">
                                <span class="d-block fw-bold">Étudiant</span>
                                <span class="text-secondary small">Je souhaite trouver un stage.</span>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="list-group-item list-group-item-action h-100 p-3" href="index.php?action=inscriptionEntreprise">
                                <span class="d-block fw-bold">Entreprise</span>
                                <span class="text-secondary small">Je souhaite accueillir des stagiaires.</span>
                            </a>
                        </div>
                    </div>

                    <p class="text-center small mt-3 mb-0">Déjà inscrit ? <a href="index.php?action=connexion">Se connecter</a></p>
                    <p class="text-center small mt-2 mb-0"><a href="index.php">Retour à l'accueil</a></p>
                </div>
            </section>
        </div>
    </div>
</main>
<script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
