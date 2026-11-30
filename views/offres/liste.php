<!DOCTYPE html>
<html lang="fr">


<head>
    <meta charset="UTF-8">
    <title>Liste des offres  Trouve1Stage </title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f8fafc; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 12px; text-align: left; }
        th { background-color: #f1f5f9; color: #334155; }
        .badge { background: #dbeafe; color: #1d4ed8; padding: 4px 8px; border-radius: 20px; font-weight: bold; font-size: 0.85em; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>

<body>
<h2>Liste des offres de stage</h2>
<table>
    <tr>
        <th>Titre</th>
        <th>Ville</th>
        <th>Durée</th>
        <th>Source</th>
        <th>Action</th>
    </tr>

    <?php foreach ($offres as $offre): ?>
    <tr>
        <td><?= htmlspecialchars($offre['titre']) ?></td>
        <td><?= htmlspecialchars($offre['ville']) ?></td>
        <td><?= htmlspecialchars($offre['duree_semaines']) ?> semaines</td>
        <td><span class="badge"><?= htmlspecialchars($offre['source']) ?></span></td>
        <td>
            <?php if (!empty($offre['url_externe'])): ?>
                <a href="<?= htmlspecialchars($offre['url_externe']) ?>" target="_blank">Voir l'offre</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>


</html>