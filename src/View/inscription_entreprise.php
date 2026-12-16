<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription entreprise — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<?php require __DIR__ . '/entete_visiteur.php'; ?>

<main class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <section class="card rounded-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Présente ton entreprise</h1>
                    <p class="text-secondary small mb-4">Crée le compte du responsable et renseigne les informations de l'entreprise.</p>

                    <?php if ($erreur): ?>
                        <div class="alert alert-danger rounded-0"><?= e($erreur) ?></div>
                    <?php endif; ?>

                    <form action="index.php?action=traiterInscription" method="POST">
                        <!-- Le type permet au traitement de créer les deux enregistrements liés. -->
                        <input type="hidden" name="type_compte" value="entreprise">

                        <h2 class="h5 mb-3">1. Responsable du compte</h2>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="prenom">Prénom du responsable</label>
                                <input class="form-control rounded-0" id="prenom" name="prenom" type="text" maxlength="50" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="nom">Nom du responsable</label>
                                <input class="form-control rounded-0" id="nom" name="nom" type="text" maxlength="50" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="email">E-mail de connexion</label>
                                <input class="form-control rounded-0" id="email" name="email" type="email" maxlength="100" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="telephone">Téléphone</label>
                                <input class="form-control rounded-0" id="telephone" name="telephone" type="tel" maxlength="20" placeholder="06 12 34 56 78">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="mot_de_passe">Mot de passe</label>
                            <input class="form-control rounded-0" id="mot_de_passe" name="mot_de_passe" type="password" required>
                        </div>

                        <h2 class="h5 mt-4 mb-3">2. Informations de l'entreprise</h2>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="entreprise">Nom de l'entreprise</label>
                                <input class="form-control rounded-0" id="entreprise" name="entreprise" type="text" maxlength="50" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="siren">Numéro SIREN</label>
                                <input class="form-control rounded-0" id="siren" name="siren" type="text" inputmode="numeric" pattern="[0-9]{9}" maxlength="9" placeholder="9 chiffres" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="siege">Ville du siège</label>
                                <input class="form-control rounded-0" id="siege" name="siege" type="text" maxlength="100" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="code_postal">Code postal</label>
                                <input class="form-control rounded-0" id="code_postal" name="code_postal" type="text" inputmode="numeric" maxlength="10" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="code_naf">Code NAF</label>
                                <select class="form-select rounded-0" id="code_naf" name="code_naf" required>
                                    <option value="">Choisir un code</option>
                                    <?php foreach ($codes as $code): ?>
                                        <option value="<?= e($code['Code']) ?>"><?= e($code['Code'] . ' — ' . $code['Libellé']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small" for="site">Site internet (facultatif)</label>
                                <input class="form-control rounded-0" id="site" name="site" type="url" maxlength="255" placeholder="https://...">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="carriere">Page carrière (facultatif)</label>
                            <input class="form-control rounded-0" id="carriere" name="carriere" type="url" maxlength="255" placeholder="https://...">
                        </div>

                        <button class="btn btn-outline-dark rounded-0 w-100" type="submit">Créer le compte entreprise</button>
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
