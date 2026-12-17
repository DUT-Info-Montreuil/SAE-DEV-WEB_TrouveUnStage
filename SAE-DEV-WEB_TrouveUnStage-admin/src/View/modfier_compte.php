
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un compte</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 30px;
        }

        .conteneur {
            max-width: 450px;
            margin: auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 15px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            display: inline-block;
            margin-top: 15px;
        }

        .erreur {
            color: red;
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>Modifier un compte</h1>

    <?php if ($erreur !== ''): ?>
        <p class="erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=enregistrerModificationCompteAdmin">

        <input type="hidden" name="id"
               value="<?= e($compte['ID']) ?>">

        <label>Nom</label>
        <input type="text" name="nom"
               value="<?= e($compte['Nom']) ?>" required>

        <label>Prénom</label>
        <input type="text" name="prenom"
               value="<?= e($compte['Prenom']) ?>" required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= e($compte['Email']) ?>" required>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <a href="index.php?action=administration">
        Retour à la gestion des comptes
    </a>

</div>

</body>
</html>
