<?php
// Variables fournies par FiltreController : $mesFiltres, $nomsDepartements, $erreur, $message
$utilisateur = $_SESSION['utilisateur'];

// Cases de présence modifiables (clé = nom du champ et de la propriété de Filtre)
$cases = [
    'tel'      => 'Avec téléphone',
    'email'    => 'Avec e-mail',
    'carriere' => 'Page carrière',
    'site'     => 'Site web',
    'gmaps'    => 'Lien Google Maps',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes filtres — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <script src="bootstrap/bootstrap.bundle.min.js" defer></script>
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
        <div class="col-lg-10">
            <h1 class="h4 mb-1">Mes filtres</h1>
            <p class="text-secondary small mb-4">Filtres enregistrés pour la recherche d'entreprises.</p>

            <?php if ($message): ?>
                <div class="alert alert-success rounded-0"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($erreur): ?>
                <div class="alert alert-danger rounded-0"><?= e($erreur) ?></div>
            <?php endif; ?>

            <?php if (!$mesFiltres): ?>
                <div class="card rounded-0">
                    <div class="card-body">
                        <p class="text-secondary mb-2">Tu n'as pas encore de filtre enregistré.</p>
                        <a href="index.php?action=entreprises">Lance une recherche d'entreprises</a> puis enregistre tes filtres avec un nom.
                    </div>
                </div>
            <?php endif; ?>

            <?php foreach ($mesFiltres as $filtre): ?>
                <form method="post" action="index.php?action=modifierFiltre" class="card rounded-0 mb-3">
                    <div class="card-body">
                        <input type="hidden" name="jeton" value="<?= e(jetonCsrf()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$filtre->id ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold small" for="nom-<?= (int)$filtre->id ?>">Nom du filtre</label>
                            <input class="form-control rounded-0" id="nom-<?= (int)$filtre->id ?>" name="nom_filtre" type="text" maxlength="50" value="<?= e($filtre->nom) ?>" required>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mb-3">
                            <?php foreach ($cases as $cle => $libelle): ?>
                                <div class="form-check">
                                    <input class="form-check-input rounded-0" type="checkbox" name="<?= e($cle) ?>" value="1" id="<?= e($cle) ?>-<?= (int)$filtre->id ?>" <?= $filtre->$cle ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="<?= e($cle) ?>-<?= (int)$filtre->id ?>"><?= e($libelle) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="col-md-5 mb-3">
                            <label class="form-label" for="departement-<?= (int)$filtre->id ?>">Département :</label>
                            <select class="form-select rounded-0" name="departement" id="departement-<?= (int)$filtre->id ?>">
                                <option value="">Tous</option>
                                <?php foreach ($nomsDepartements as $code => $nom): ?>
                                    <option value="<?= e($code) ?>" <?= $filtre->departement === (string)$code ? 'selected' : '' ?>>
                                        <?= e($nom !== '' ? $code . ' - ' . $nom : $code) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <button type="submit" class="btn btn-outline-dark rounded-0">Enregistrer</button>
                            <button type="submit" class="btn btn-outline-danger rounded-0" formaction="index.php?action=supprimerFiltre" formnovalidate>Supprimer</button>
                            <a class="ms-sm-auto" href="index.php?action=appliquerFiltre&amp;id=<?= (int)$filtre->id ?>">Voir les entreprises</a>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
    </div>
</main>
</body>
</html>
