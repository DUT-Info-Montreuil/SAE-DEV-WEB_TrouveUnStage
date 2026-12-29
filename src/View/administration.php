<?php
if (empty($_SESSION['utilisateur']['ADMIN'])) {
    header('Location: index.php?action=tableauDeBord');
    exit;
}

$type = ($type ?? 'etudiant') === 'entreprise' ? 'entreprise' : 'etudiant';
$titre = ($type === 'entreprise') ? 'Gestion des comptes entreprises' : 'Gestion des comptes étudiants';
$description = ($type === 'entreprise')
        ? 'Voici tous les comptes entreprises inscrits sur Trouve1Stage.'
        : 'Voici tous les comptes étudiants inscrits sur Trouve1Stage.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e($titre) ?> - Trouve1Stage</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f4f6f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #e9eef5;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .actions a,
        .actions button {
            display: inline-block;
            width: 110px;
            height: 38px;
            box-sizing: border-box;
            padding: 10px 0;
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            color: white;
            font-size: 14px;
            line-height: 18px;
        }

        .modifier {
            background-color: #2563eb;
        }

        .modifier:hover {
            background-color: #1d4ed8;
        }

        .supprimer {
            background-color: #dc2626;
        }

        .supprimer:hover {
            background-color: #b91c1c;
        }

        .retour {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #555;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .actions form {
            margin: 0;
        }
    </style>
</head>

<body>

<h1><?= e($titre) ?></h1>

<p><?= e($description) ?></p>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Type de compte</th>
        <th>Actions</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($utilisateurs as $utilisateur): ?>
        <tr>
            <td><?= e($utilisateur['ID']) ?></td>
            <td><?= e($utilisateur['Nom'] ?? '') ?></td>
            <td><?= e($utilisateur['Prénom'] ?? '') ?></td>
            <td><?= e($utilisateur['Email']) ?></td>

            <td>
                <?php if ($utilisateur['ADMIN']): ?>
                    Administrateur
                <?php elseif ($utilisateur['Est_Entreprise']): ?>
                    Entreprise
                <?php else: ?>
                    Étudiant
                <?php endif; ?>
            </td>

            <td>
                <div class="actions">

                    <a class="modifier"
                       href="index.php?action=modifierCompteAdmin&id=<?= e($utilisateur['ID']) ?>&type=<?= e($type) ?>">
                        Modifier
                    </a>

                    <?php if ((int)$utilisateur['ID'] !== (int)$_SESSION['utilisateur']['ID']): ?>

                        <form method="POST"
                              action="index.php?action=supprimerCompteAdmin"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce compte ?');">

                            <input type="hidden" name="id"
                                   value="<?= e($utilisateur['ID']) ?>">
                            <input type="hidden" name="type"
                                   value="<?= e($type) ?>">

                            <button class="supprimer" type="submit">
                                Supprimer
                            </button>

                        </form>

                    <?php endif; ?>

                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<a class="retour" href="index.php?action=tableauDeBord">
    Retour au tableau de bord
</a>

</body>
</html>