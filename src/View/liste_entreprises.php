<?php
// Variables fournies par EntrepriseController : $filtres, $entreprises, $nombre, $departements, $nomsDepartements,
// $peutFiltrer, $mesFiltres, $erreur, $message
$utilisateur = $_SESSION['utilisateur'];

// Données complètes des fiches, lues par script.js pour la fenêtre de détail
$fiches = array_map(fn($ent) => $ent->versFiche($nomsDepartements), $entreprises);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entreprises — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <script src="bootstrap/bootstrap.bundle.min.js" defer></script>
    <script src="script.js" defer></script>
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
            <a class="nav-link" href="index.php?action=tableauDeBord">Mon espace</a>
            <a class="nav-link" href="index.php?action=deconnexion"><?= e($utilisateur['Prénom']) ?> · Déconnexion</a>
        </div>
    </div>
</nav>

<main class="container my-4">
    <?php if ($message): ?>
        <div class="alert alert-success rounded-0"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alert alert-danger rounded-0"><?= e($erreur) ?></div>
    <?php endif; ?>

    <form method="get" action="index.php" class="card rounded-0 mb-4">
        <div class="card-body">
            <input type="hidden" name="action" value="entreprises">

            <h2 class="h5 mb-3">Filtres de recherche</h2>

            <div class="d-flex flex-wrap gap-3 mb-3">
                <div class="form-check">
                    <input class="form-check-input rounded-0" type="checkbox" name="tel" value="1" id="filtre-tel" <?= $filtres['tel'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="filtre-tel">Avec téléphone</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input rounded-0" type="checkbox" name="email" value="1" id="filtre-email" <?= $filtres['email'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="filtre-email">Avec e-mail</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input rounded-0" type="checkbox" name="carriere" value="1" id="filtre-carriere" <?= $filtres['carriere'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="filtre-carriere">Page carrière</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input rounded-0" type="checkbox" name="site" value="1" id="filtre-site" <?= $filtres['site'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="filtre-site">Site web</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input rounded-0" type="checkbox" name="gmaps" value="1" id="filtre-gmaps" <?= $filtres['gmaps'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="filtre-gmaps">Lien Google Maps</label>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="departement">Département :</label>
                <select class="form-select rounded-0" name="departement" id="departement">
                    <option value="">Tous</option>
                    <?php foreach ($departements as $code => $nom): ?>
                        <option value="<?= e($code) ?>" <?= $filtres['departement'] === (string)$code ? 'selected' : '' ?>>
                            <?= e($nom !== '' ? $code . ' - ' . $nom : $code) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-outline-dark rounded-0">Rechercher</button>
                <a href="index.php?action=entreprises">Réinitialiser</a>
            </div>
        </div>
    </form>

    <?php if ($peutFiltrer): ?>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card rounded-0 h-100">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Mes filtres</h2>
                        <?php if ($mesFiltres): ?>
                            <form method="get" action="index.php" class="d-flex gap-2">
                                <input type="hidden" name="action" value="appliquerFiltre">
                                <select class="form-select rounded-0" name="id" aria-label="Choisir un filtre enregistré">
                                    <?php foreach ($mesFiltres as $filtre): ?>
                                        <option value="<?= (int)$filtre->id ?>"><?= e($filtre->nom) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-outline-dark rounded-0">Appliquer</button>
                            </form>
                        <?php else: ?>
                            <p class="text-secondary small mb-0">Aucun filtre enregistré pour l'instant.</p>
                        <?php endif; ?>
                        <p class="small mt-3 mb-0"><a href="index.php?action=filtres">Gérer mes filtres</a></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <form method="post" action="index.php?action=enregistrerFiltre" class="card rounded-0 h-100">
                    <div class="card-body">
                        <input type="hidden" name="jeton" value="<?= e(jetonCsrf()) ?>">
                        <?php foreach (['tel', 'email', 'carriere', 'site', 'gmaps'] as $cle): ?>
                            <?php if ($filtres[$cle]): ?>
                                <input type="hidden" name="<?= e($cle) ?>" value="1">
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if ($filtres['departement'] !== ''): ?>
                            <input type="hidden" name="departement" value="<?= e($filtres['departement']) ?>">
                        <?php endif; ?>

                        <h2 class="h5 mb-3">Enregistrer ces filtres</h2>
                        <p class="text-secondary small">Enregistre les filtres de la recherche affichée.</p>
                        <div class="d-flex gap-2">
                            <input class="form-control rounded-0" type="text" name="nom_filtre" maxlength="50" placeholder="Nom du filtre" aria-label="Nom du filtre" required>
                            <button type="submit" class="btn btn-outline-dark rounded-0">Enregistrer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <section>
        <h2 class="h5 mb-3">Résultats (<?= (int)$nombre ?> entreprise<?= $nombre > 1 ? 's' : '' ?> trouvée<?= $nombre > 1 ? 's' : '' ?>)</h2>

        <?php if ($nombre === 0): ?>
            <p class="text-secondary fst-italic">Aucune entreprise ne correspond à votre recherche.</p>
        <?php else: ?>
            <p class="text-secondary small">Cliquez sur une entreprise pour voir toutes ses informations.</p>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                <?php foreach ($entreprises as $ent): ?>
                    <?php
                    // Secteur : libellé NAF s'il existe, sinon le code
                    $secteur = estRenseigne($ent->libelleNaf) ? $ent->libelleNaf : $ent->codeNaf;
                    // Localisation : ville du siège et département
                    $lieu = array_filter([$ent->siege, $ent->departementAffiche($nomsDepartements)]);
                    // Étiquettes : liens disponibles pour cette entreprise
                    $etiquettes = array_filter([
                        'Site web'      => $ent->site,
                        'Page carrière' => $ent->lienPageCarriere,
                        'Google Maps'   => $ent->lienGmaps,
                    ], 'estRenseigne');
                    ?>
                    <div class="col">
                        <article class="card h-100 rounded-0 carte-entreprise" role="button" tabindex="0" data-id="<?= (int)$ent->id ?>">
                            <div class="card-body">
                                <h3 class="h5 fw-bold mb-2"><?= e($ent->nom) ?></h3>
                                <p class="text-secondary mb-0"><?= e($secteur) ?></p>
                                <p class="text-secondary"><?= e(implode(' — ', $lieu)) ?></p>

                                <?php if (estRenseigne($ent->email) || estRenseigne($ent->telephone)): ?>
                                    <p class="small mb-2">
                                        <?php if (estRenseigne($ent->email)): ?><span class="d-block"><?= e($ent->email) ?></span><?php endif; ?>
                                        <?php if (estRenseigne($ent->telephone)): ?><span class="d-block"><?= e($ent->telephone) ?></span><?php endif; ?>
                                    </p>
                                <?php endif; ?>

                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($etiquettes as $libelle => $valeur): ?>
                                        <span class="badge bg-secondary-subtle text-body fw-normal"><?= e($libelle) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- Fenêtre de détail d'une entreprise (remplie par script.js) -->
<div class="modal fade" id="fiche" tabindex="-1" aria-labelledby="fiche-titre" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h2 class="modal-title h5" id="fiche-titre"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0" id="fiche-infos"></dl>
            </div>
        </div>
    </div>
</div>

<script type="application/json" id="donnees-entreprises"><?=
    json_encode($fiches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)
?></script>
</body>
</html>
