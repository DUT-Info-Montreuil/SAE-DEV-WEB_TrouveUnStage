
<?php
$utilisateur = $_SESSION['utilisateur'];
$estEntreprise = (bool)$utilisateur['Est_Entreprise'];
$estAdmin = !empty($utilisateur['ADMIN']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Trouve1Stage</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .conteneur {
            max-width: 800px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #222;
        }

        .bouton {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 18px;
            margin: 8px 5px 8px 0;
            text-decoration: none;
            border-radius: 6px;
        }

        .bouton:hover {
            background-color: #1d4ed8;
        }

        .deconnexion {
            background-color: #dc2626;
        }

        .deconnexion:hover {
            background-color: #b91c1c;
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>Bienvenue sur Trouve1Stage !</h1>

    <p>
        Bonjour
        <strong><?= e($utilisateur['Prénom'] . ' ' . $utilisateur['Nom']) ?></strong>
    </p>

    <?php if ($estAdmin): ?>

        <h2>Espace administrateur</h2>

        <p>Bienvenue dans votre espace d'administration.</p>

        <a class="bouton" href="index.php?action=administration">
            Gérer les comptes
        </a>

    <?php elseif ($estEntreprise): ?>

        <h2>Espace entreprise</h2>

        <p>Bienvenue dans votre espace entreprise.</p>

    <?php else: ?>

        <h2>Espace étudiant</h2>

        <p>Bienvenue dans votre espace étudiant.</p>

    <?php endif; ?>

    <hr>

    <a class="bouton" href="index.php?action=profil">
        Mon profil
    </a>

    <a class="bouton" href="index.php?action=entreprises">
        Voir les entreprises
    </a>

    <a class="bouton deconnexion" href="index.php?action=deconnexion">
        Déconnexion
    </a>

</div>

</body>
</html>
