<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription étudiant — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/entete_visiteur.php'; ?>

<main class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <section class="card rounded-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Crée ton compte étudiant</h1>
                    <p class="text-secondary small mb-4">Renseigne tes informations pour rejoindre Trouve1Stage.</p>

                    <?php if ($erreur): ?>
                        <div class="alert alert-danger rounded-0"><?= e($erreur) ?></div>
                    <?php endif; ?>

                    <form action="index.php?action=traiterInscription" method="POST">
                        <!-- Le champ caché indique au traitement PHP qu'il s'agit d'un compte étudiant. -->
                        <input type="hidden" name="type_compte" value="etudiant">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="prenom">Prénom</label>
                                <input class="form-control rounded-0" id="prenom" name="prenom" type="text" maxlength="50" placeholder="Ex. Amine" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="nom">Nom</label>
                                <input class="form-control rounded-0" id="nom" name="nom" type="text" maxlength="50" placeholder="Ex. Martin" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="email">Adresse e-mail</label>
                            <input class="form-control rounded-0" id="email" name="email" type="email" maxlength="100" placeholder="toi@exemple.fr" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="mot_de_passe">Mot de passe</label>
                            <input class="form-control rounded-0" id="mot_de_passe" name="mot_de_passe" type="password" placeholder="Ton mot de passe" required>
                        </div>
                        <button class="btn btn-outline-dark rounded-0 w-100" type="submit">Créer mon compte</button>
                    </form>

                    <p class="text-center small mt-3 mb-0">Déjà inscrit ? <a href="index.php?action=connexion">Se connecter</a></p>
                    <p class="text-center small mt-2 mb-0"><a href="index.php?action=choixInscription">← Choisir un autre profil</a></p>
                </div>
            </section>
        </div>
    </div>
</main>
<script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
