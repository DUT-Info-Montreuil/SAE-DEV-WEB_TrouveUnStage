<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trouve1Stage — Le stage qui te correspond</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Trouve1Stage</a>
    <nav>
        <a href="index.php?action=connexion">Se connecter</a>
        <a class="btn btn-small" href="index.php?action=choixInscription">Créer un compte</a>
    </nav>
</header>

<main class="home-main">
    <section class="home-card">
        <h1>Bienvenue sur Trouve1Stage</h1>
        <p>Une plateforme qui facilite la rencontre entre les étudiants à la recherche d'un stage et les entreprises qui souhaitent accueillir des stagiaires.</p>
        <div class="home-actions">
            <a class="btn" href="index.php?action=choixInscription">Créer un compte</a>
            <a class="btn home-secondary" href="index.php?action=connexion">Se connecter</a>
        </div>
    </section>
    <section class="home-profiles">
        <article class="home-profile">
            <h2>Étudiant</h2>
            <p>Crée ton compte pour préparer ta recherche de stage.</p>
        </article>
        <article class="home-profile">
            <h2>Entreprise</h2>
            <p>Crée ton espace pour accueillir des stagiaires.</p>
        </article>
    </section>
</main>
<footer>© <?= date('Y') ?> Trouve1Stage · Projet étudiant</footer>
</body>
</html>
