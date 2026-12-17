<?php
// Détecte si la vue est exécutée via public/index.php ou ouverte directement depuis src/View/
$estViaIndex = (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php');
$basePublic = $estViaIndex ? '' : '../../public/';
$urlBaseOffres = $estViaIndex ? 'index.php?action=offres' : 'liste_offres.php';

$filtresCourants = [
        'titre'     => trim((string)($_GET['titre'] ?? '')),
        'ville'     => trim((string)($_GET['ville'] ?? '')),
        'duree_max' => trim((string)($_GET['duree_max'] ?? '')),
        'source'    => trim((string)($_GET['source'] ?? '')),
];

$aParametresFiltreDansUrl = array_key_exists('titre', $_GET)
        || array_key_exists('ville', $_GET)
        || array_key_exists('duree_max', $_GET)
        || array_key_exists('source', $_GET);

// Si la page est ouverte directement ou si des paramètres de filtre sont passés dans l'URL, on filtre côté vue
if (!isset($offres) || $aParametresFiltreDansUrl) {
    require_once __DIR__ . '/../Repository/OffreBD.php';
    $offreBD = new OffreBD();
    $offres = $offreBD->filtrerOffres($filtresCourants);
}

$nbOffres = count($offres);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des offres - Trouve1Stage</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePublic, ENT_QUOTES, 'UTF-8') ?>bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-sm bg-white border-bottom px-3 px-sm-5 py-3 mb-4">
    <a class="navbar-brand m-0 fw-bold" href="<?= $estViaIndex ? 'index.php' : '../../public/index.php' ?>">
        <img src="<?= htmlspecialchars($basePublic, ENT_QUOTES, 'UTF-8') ?>images/logo.png" alt="Trouve1Stage" height="36" class="me-2">
        Trouve1Stage
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuOffres" aria-controls="menuOffres" aria-expanded="false" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuOffres">
        <div class="navbar-nav ms-auto align-items-sm-center gap-sm-2">
            <a class="nav-link active fw-semibold" href="<?= $estViaIndex ? 'index.php?action=offres' : '../../public/index.php?action=offres' ?>">Offres</a>
            <a class="nav-link" href="<?= $estViaIndex ? 'index.php?action=entreprises' : '../../public/index.php?action=entreprises' ?>">Entreprises</a>
            <a class="nav-link" href="<?= $estViaIndex ? 'index.php?action=filtres' : '../../public/index.php?action=filtres' ?>">Filtres</a>
            <a class="nav-link" href="<?= $estViaIndex ? 'index.php?action=connexion' : '../../public/index.php?action=connexion' ?>">Connexion</a>
            <a class="nav-link" href="<?= $estViaIndex ? 'index.php?action=profil' : '../../public/index.php?action=profil' ?>">Mon espace</a>
        </div>
    </div>
</nav>

<div class="container pb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Liste des offres de stage</h1>
        <span id="compteur-offres" class="badge text-bg-primary fs-6">
            <?= $nbOffres ?> <?= $nbOffres > 1 ? 'offres trouvées' : 'offre trouvée' ?>
        </span>
    </div>

    <form id="form-filtres" method="GET" action="<?= htmlspecialchars($urlBaseOffres, ENT_QUOTES, 'UTF-8') ?>" class="card shadow-sm mb-4">
        <?php if ($estViaIndex): ?>
            <input type="hidden" name="action" value="offres">
        <?php endif; ?>
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-3">
                <label for="titre" class="form-label">Mot-clé / Titre</label>
                <input type="text"
                       id="titre"
                       name="titre"
                       class="form-control"
                       placeholder="Ex. Développeur, Data..."
                       value="<?= htmlspecialchars($filtresCourants['titre'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-3">
                <label for="ville" class="form-label">Ville</label>
                <input type="text"
                       id="ville"
                       name="ville"
                       class="form-control"
                       placeholder="Ex. Paris, Lyon..."
                       value="<?= htmlspecialchars($filtresCourants['ville'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-2">
                <label for="duree_max" class="form-label">Durée max</label>
                <select id="duree_max" name="duree_max" class="form-select">
                    <option value="">Toutes</option>
                    <?php foreach ([8, 10, 12, 16, 24] as $semaines): ?>
                        <option value="<?= $semaines ?>" <?= ($filtresCourants['duree_max'] === (string)$semaines) ? 'selected' : '' ?>>
                            <?= $semaines ?> semaines
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="source" class="form-label">Source</label>
                <select id="source" name="source" class="form-select">
                    <option value="">Toutes</option>
                    <?php foreach (['LinkedIn', 'Indeed', 'Welcome to the Jungle', 'APEC', 'HelloWork', '1jeune1solution'] as $src): ?>
                        <option value="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>" <?= ($filtresCourants['source'] === $src) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                <a href="<?= htmlspecialchars($urlBaseOffres, ENT_QUOTES, 'UTF-8') ?>" id="btn-reset" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Logo</th>
                        <th>Titre</th>
                        <th>Ville</th>
                        <th>Durée</th>
                        <th>Source</th>
                        <th class="text-end">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($offres)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucune offre ne correspond aux filtres sélectionnés.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($offres as $offre): ?>
                            <?php
                            $nomFichier = !empty($offre->logo) ? basename((string)$offre->logo) : '';
                            $candidats = array_filter([
                                    $nomFichier !== '' ? 'images/entreprises/' . $nomFichier : null,
                                    $nomFichier !== '' ? 'images/' . $nomFichier : null,
                                    'images/logo.png',
                            ]);
                            $cheminLogo = 'images/logo.png';
                            foreach ($candidats as $c) {
                                if (is_file(__DIR__ . '/../../public/' . $c)) {
                                    $cheminLogo = $c;
                                    break;
                                }
                            }
                            ?>
                            <tr>
                                <td class="text-nowrap">
                                    <?php if (is_file(__DIR__ . '/../../public/' . $cheminLogo)): ?>
                                        <img src="<?= htmlspecialchars($basePublic . $cheminLogo, ENT_QUOTES, 'UTF-8') ?>"
                                             alt="Logo <?= htmlspecialchars((string)$offre->titre, ENT_QUOTES, 'UTF-8') ?>"
                                             class="rounded"
                                             style="height: 28px; width: auto; object-fit: contain;">
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars((string)$offre->titre, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$offre->ville, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($offre->dureeSemaines !== null): ?>
                                        <?= htmlspecialchars((string)$offre->dureeSemaines, ENT_QUOTES, 'UTF-8') ?> semaines
                                    <?php else: ?>
                                        <span class="text-muted">Non précisée</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge rounded-pill text-bg-primary">
                                        <?= htmlspecialchars((string)$offre->source, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($offre->urlExterne !== null): ?>
                                        <a href="<?= htmlspecialchars((string)$offre->urlExterne, ENT_QUOTES, 'UTF-8') ?>"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-primary">
                                            Voir l'offre
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="<?= htmlspecialchars($basePublic, ENT_QUOTES, 'UTF-8') ?>bootstrap/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const STORAGE_KEY = 'trouve1stage_filtres_offres';
        const form = document.getElementById('form-filtres');
        const resetBtn = document.getElementById('btn-reset');
        if (!form) return;

        const champs = ['titre', 'ville', 'duree_max', 'source'];
        const estViaIndex = <?= $estViaIndex ? 'true' : 'false' ?>;

        const urlParams = new URLSearchParams(window.location.search);
        const aParametresDansUrl = champs.some((nom) => urlParams.has(nom));

        if (!aParametresDansUrl) {
            const sauvegarde = localStorage.getItem(STORAGE_KEY);
            if (sauvegarde) {
                try {
                    const data = JSON.parse(sauvegarde);
                    const params = new URLSearchParams();
                    if (estViaIndex) {
                        params.set('action', 'offres');
                    }
                    let hasAnyFilter = false;
                    champs.forEach((nom) => {
                        if (data[nom]) {
                            params.set(nom, data[nom]);
                            hasAnyFilter = true;
                        }
                    });
                    if (hasAnyFilter) {
                        window.location.replace(window.location.pathname + '?' + params.toString());
                        return;
                    }
                } catch (e) {}
            }
        }

        function sauvegarderFiltres() {
            const etat = {};
            let hasAnyFilter = false;
            champs.forEach((nom) => {
                const el = form.elements[nom];
                const val = el ? el.value.trim() : '';
                etat[nom] = val;
                if (val) hasAnyFilter = true;
            });
            if (hasAnyFilter) {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(etat));
            } else {
                localStorage.removeItem(STORAGE_KEY);
            }
        }

        form.addEventListener('submit', sauvegarderFiltres);
        champs.forEach((nom) => {
            const el = form.elements[nom];
            if (el) el.addEventListener('change', sauvegarderFiltres);
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                localStorage.removeItem(STORAGE_KEY);
            });
        }
    })();
</script>
</body>
</html>