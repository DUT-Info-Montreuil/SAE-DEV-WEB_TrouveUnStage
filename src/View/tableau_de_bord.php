<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Mon espace — Trouve1Stage</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar dashboard-nav"><a class="brand" href="index.php"><span class="brand-mark">T</span> Trouve1Stage</a><div class="nav-user"><span class="user-dot"><?= e(mb_substr($utilisateur['Prénom'] ?: 'U', 0, 1)) ?></span><span><?= e($utilisateur['Prénom'] . ' ' . $utilisateur['Nom']) ?></span><a class="nav-login" href="index.php?action=deconnexion">Déconnexion</a></div></header>
<main class="dashboard">
    <div class="welcome-row"><div><span class="eyebrow">TON ESPACE PERSONNEL</span><h1>Bonjour <?= e($utilisateur['Prénom']) ?> <span>✦</span></h1><p>Bienvenue sur ton espace Trouve1Stage.</p></div><span class="status-pill">● Compte actif</span></div>
    <section class="welcome-card"><div><span class="eyebrow light-eyebrow"><?= $estEntreprise ? 'ESPACE ENTREPRISE' : 'ESPACE ÉTUDIANT' ?></span><h2><?= $estEntreprise ? 'Bienvenue dans votre espace entreprise.' : 'Prêt à trouver ta prochaine expérience ?' ?></h2><p><?= $estEntreprise ? 'Ton compte entreprise est créé. Les prochaines fonctionnalités permettront de publier et gérer tes offres de stage.' : 'Ton compte étudiant est créé. Les prochaines fonctionnalités permettront de compléter ton profil et de consulter les offres de stage.' ?></p></div><div class="welcome-symbol"><?= $estEntreprise ? '▦' : '✦' ?></div></section>
    <div class="dashboard-grid">
        <article class="dashboard-tile"><span class="tile-icon">◎</span><h3>Mon profil</h3><p>Ton compte est créé avec l'adresse <?= e($utilisateur['Email']) ?>.</p><span class="tile-tag">Disponible prochainement</span></article>
        <article class="dashboard-tile"><span class="tile-icon">↗</span><h3><?= $estEntreprise ? 'Mes offres' : 'Offres de stage' ?></h3><p><?= $estEntreprise ? 'La publication des offres sera ajoutée dans un prochain sprint.' : 'La recherche et la consultation des offres seront ajoutées dans un prochain sprint.' ?></p><span class="tile-tag">Prochain sprint</span></article>
    </div>
</main>
</body>
</html>
