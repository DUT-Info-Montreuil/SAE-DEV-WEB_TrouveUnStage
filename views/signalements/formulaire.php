<?php
$motifs = [
    'Offre frauduleuse ou arnaque',
    'Offre expirée',
    'Informations erronées',
    'Entreprise fermée',
    'Comportement abusif',
    'Autre'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Signalement - Trouve1Stage</title>
</head>
<body>
<h2>Signaler : <?= htmlspecialchars($cible['Prénom'] . ' ' . $cible['Nom']) ?></h2>

<?php if ($erreur !== ''): ?>
    <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="index.php?action=enregistrerSignalement">
    <input type="hidden" name="utilisateur" value="<?= (int)$idSignale ?>">

    <p>
        <label for="motif">Motif :</label>
        <select name="motif" id="motif">
            <option value="">-- Choisir --</option>
            <?php foreach ($motifs as $m): ?>
                <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <button type="submit">Envoyer le signalement</button>
</form>
</body>
</html>