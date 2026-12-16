<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/entete_visiteur.php'; ?>

<main class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <section class="card rounded-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Connexion</h1>
                    <p class="text-secondary small mb-4">Connexion à votre espace</p>

                    <?php if ($erreur): ?>
                        <div class="alert alert-danger rounded-0"><?= e($erreur) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?action=connexion">
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="email">Adresse e-mail</label>
                            <input class="form-control rounded-0" id="email" name="email" type="email" autocomplete="email" placeholder="Exemple : nom@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="mot_de_passe">Mot de passe</label>
                            <input class="form-control rounded-0" id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" placeholder="Ton mot de passe" required>
                        </div>
                        <button class="btn btn-outline-dark rounded-0 w-100" type="submit">Se connecter</button>
                    </form>

                    <p class="text-center small mt-3 mb-0">Pas encore de compte ? <a href="index.php?action=choixInscription">Créer un compte</a></p>
                    <p class="text-center small mt-2 mb-0"><a href="index.php">Retour à l'accueil</a></p>
                </div>
            </section>
        </div>
    </div>
</main>
<script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
