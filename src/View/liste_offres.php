<?php
// Si la page est ouverte directement sans passer par le contrôleur, on récupère les offres ici en secours
if (!isset($offres)) {
    require_once __DIR__ . '/../Repository/OffreBD.php';
    $offreBD = new OffreBD();
    $filtresCourants = [
            'titre'     => $_GET['titre'] ?? '',
            'ville'     => $_GET['ville'] ?? '',
            'duree_max' => $_GET['duree_max'] ?? '',
            'source'    => $_GET['source'] ?? '',
    ];
    $offres = $offreBD->filtrerOffres($filtresCourants);
} else {
    $filtresCourants = [
            'titre'     => $_GET['titre'] ?? '',
            'ville'     => $_GET['ville'] ?? '',
            'duree_max' => $_GET['duree_max'] ?? '',
            'source'    => $_GET['source'] ?? '',
    ];
}

$nbOffres = count($offres);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des offres - Trouve1Stage</title>
    <link rel="stylesheet" href="../../public/bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Liste des offres de stage</h1>
        <span id="compteur-offres" class="badge text-bg-primary fs-6">
            <?= $nbOffres ?> <?= $nbOffres > 1 ? 'offres trouvées' : 'offre trouvée' ?>
        </span>
    </div>

    <form id="form-filtres" method="GET" action="" class="card shadow-sm mb-4">
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-3">
                <label for="titre" class="form-label">Mot-clé / Titre</label>
                <input type="text"
                       id="titre"
                       name="titre"
                       class="form-control"
                       placeholder="Ex. Développeur, Data..."
                       value="<?= htmlspecialchars((string)$filtresCourants['titre'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-3">
                <label for="ville" class="form-label">Ville</label>
                <input type="text"
                       id="ville"
                       name="ville"
                       class="form-control"
                       placeholder="Ex. Paris, Lyon..."
                       value="<?= htmlspecialchars((string)$filtresCourants['ville'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="col-md-2">
                <label for="duree_max" class="form-label">Durée max</label>
                <select id="duree_max" name="duree_max" class="form-select">
                    <option value="">Toutes</option>
                    <?php foreach ([8, 10, 12, 16, 24] as $semaines): ?>
                        <option value="<?= $semaines ?>" <?= ((string)$filtresCourants['duree_max'] === (string)$semaines) ? 'selected' : '' ?>>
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
                <a href="?" id="btn-reset" class="btn btn-outline-secondary">Reset</a>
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
                                        <img src="../../public/<?= htmlspecialchars($cheminLogo, ENT_QUOTES, 'UTF-8') ?>"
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

<script src="../../public/bootstrap/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const STORAGE_KEY = 'trouve1stage_filtres_offres';
        const form = document.getElementById('form-filtres');
        const resetBtn = document.getElementById('btn-reset');
        if (!form) return;

        const champs = ['titre', 'ville', 'duree_max', 'source'];

        // Si aucun paramètre n'est dans l'URL, on restaure les derniers filtres enregistrés
        if (!window.location.search) {
            const sauvegarde = localStorage.getItem(STORAGE_KEY);
            if (sauvegarde) {
                try {
                    const data = JSON.parse(sauvegarde);
                    const params = new URLSearchParams();
                    champs.forEach((nom) => {
                        if (data[nom]) params.set(nom, data[nom]);
                    });
                    if (params.toString()) {
                        window.location.replace(window.location.pathname + '?' + params.toString());
                        return;
                    }
                } catch (e) {}
            }
        }

        // Sauvegarde à chaque soumission ou changement
        function sauvegarderFiltres() {
            const etat = {};
            champs.forEach((nom) => {
                const el = form.elements[nom];
                if (el) etat[nom] = el.value.trim();
            });
            localStorage.setItem(STORAGE_KEY, JSON.stringify(etat));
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