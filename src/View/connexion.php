<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Connexion — Trouve1Stage</title><link rel="stylesheet" href="style.css"></head>
<body class="simple-page">
<main class="simple-card">
    <h1>Trouve1Stage</h1>
    <p class="subtitle">Connexion à votre espace</p>

    <?php if ($erreur): ?>
        <div class="alert error"><?= e($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=connexion">
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="Exemple : nom@email.com" required>
        </div>
        <div class="field">
            <label for="mot_de_passe">Mot de passe</label>
            <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" placeholder="Ton mot de passe" required>
        </div>
        <button class="btn btn-full" type="submit">Se connecter</button>
    </form>

    <p class="auth-switch">Pas encore de compte ? <a href="index.php?action=choixInscription">Créer un compte</a></p>
    <p class="auth-switch"><a href="index.php">Retour à l'accueil</a></p>
</main>
</body>
</html>
