<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des offres - Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Liste des offres de stage</h1>
        <span class="badge text-bg-secondary"><?= count($offres) ?> offre(s)</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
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
                            <td colspan="5" class="text-center text-muted py-4">
                                Aucune offre disponible pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($offres as $offre): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($offre->titre) ?></td>
                                <td><?= htmlspecialchars($offre->ville) ?></td>
                                <td>
                                    <?php if ($offre->dureeSemaines !== null): ?>
                                        <?= htmlspecialchars((string)$offre->dureeSemaines) ?> semaines
                                    <?php else: ?>
                                        <span class="text-muted">Non précisée</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                            <span class="badge rounded-pill text-bg-primary">
                                                <?= htmlspecialchars($offre->source) ?>
                                            </span>
                                </td>
                                <td class="text-end">
                                    <?php if ($offre->urlExterne !== null): ?>
                                        <a href="<?= htmlspecialchars($offre->urlExterne) ?>"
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

<script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>