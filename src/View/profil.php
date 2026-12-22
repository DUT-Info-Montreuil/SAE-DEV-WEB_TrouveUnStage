<?php
// Variables fournies par ProfilController : $utilisateur, $erreur, $message
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <script src="bootstrap/bootstrap.bundle.min.js" defer></script>
    <script src="profil.js" defer></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-sm bg-white border-bottom px-3 px-sm-5 py-3">
    <a class="navbar-brand m-0" href="index.php?action=tableauDeBord"><img src="images/logo.png" alt="Trouve1Stage" height="40"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
        <div class="navbar-nav ms-auto align-items-sm-center gap-sm-3">
            <a class="nav-link" href="index.php?action=offres">Offres</a>
            <a class="nav-link" href="index.php?action=entreprises">Entreprises</a>
            <a class="nav-link" href="index.php?action=tableauDeBord">Mon espace</a>
            <a class="nav-link" href="index.php?action=deconnexion"><?= e($utilisateur['Prénom']) ?> · Déconnexion</a>
        </div>
    </div>
</nav>

<main class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-6">
            <section class="card rounded-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Mon profil</h1>
                    <p class="text-secondary small mb-4"><?= e($utilisateur['Prénom'] . ' ' . $utilisateur['Nom']) ?> · <?= e($utilisateur['Email']) ?></p>

                    <?php if ($message): ?>
                        <div class="alert alert-success rounded-0"><?= e($message) ?></div>
                    <?php endif; ?>
                    <?php if ($erreur): ?>
                        <div class="alert alert-danger rounded-0"><?= e($erreur) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?action=modifierProfil">
                        <input type="hidden" name="jeton" value="<?= e(jetonCsrf()) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="mot_de_passe_actuel">Mot de passe actuel</label>
                            <input class="form-control rounded-0" id="mot_de_passe_actuel" name="mot_de_passe_actuel" type="password" autocomplete="current-password" required>
                            <div class="form-text">Obligatoire pour modifier ton profil ou supprimer ton compte.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                            <input class="form-control rounded-0" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" type="password" autocomplete="new-password" disabled data-apres-mot-de-passe>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="nouvel_email">Nouvelle adresse e-mail</label>
                            <input class="form-control rounded-0" id="nouvel_email" name="nouvel_email" type="email" maxlength="100" autocomplete="email" disabled data-apres-mot-de-passe>
                        </div>

                        <button class="btn btn-outline-dark rounded-0 w-100" type="submit">Confirmer</button>

                        <hr class="my-4">

                        <button class="btn btn-danger rounded-0 w-100" type="submit" formaction="index.php?action=supprimerCompte">Supprimer mon compte</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>
