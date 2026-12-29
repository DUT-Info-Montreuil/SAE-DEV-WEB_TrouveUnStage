<?php
$estAdmin = !empty($estAdmin) || !empty($utilisateur['ADMIN']) || !empty($_SESSION['utilisateur']['ADMIN']);
$roleLabel = $estAdmin ? 'ADMINISTRATEUR' : ($estEntreprise ? 'ENTREPRISE' : 'ÉTUDIANT');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace — Trouve1Stage</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar bg-white border-bottom flex-wrap gap-2 px-3 px-sm-5 py-3">
    <a class="navbar-brand m-0" href="index.php"><img src="images/logo.png" alt="Trouve1Stage" height="40"></a>
    <div class="d-flex flex-wrap align-items-center gap-3 small">
        <?php if (!$estEntreprise): ?>
            <a href="index.php?action=offres">Offres</a>
            <a href="index.php?action=entreprises">Entreprises</a>
        <?php endif; ?>
        <?php if ($estAdmin): ?>
            <a class="fw-bold" href="index.php?action=administration&type=etudiant">Comptes étudiants</a>
            <a class="fw-bold" href="index.php?action=administration&type=entreprise">Comptes entreprises</a>
        <?php endif; ?>
        <span class="rounded-circle border bg-light d-inline-flex align-items-center justify-content-center fw-bold" style="width:32px;height:32px"><?= e(mb_substr($utilisateur['Prénom'] ?: 'U', 0, 1)) ?></span>
        <span><?= e($utilisateur['Prénom'] . ' ' . $utilisateur['Nom']) ?></span>
        <a href="index.php?action=deconnexion">Déconnexion</a>
    </div>
</nav>

<main class="container my-5" style="max-width: 900px">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <span class="small fw-bold text-secondary">TON ESPACE PERSONNEL</span>
            <h1 class="h2 my-2">Bonjour <?= e($utilisateur['Prénom']) ?> <span>✦</span></h1>
            <p class="text-secondary mb-0">Bienvenue sur ton espace Trouve1Stage.</p>
        </div>
        <span class="badge text-bg-light border rounded-0 fw-normal align-self-start align-self-sm-center p-2">● Compte actif</span>
    </div>

    <section class="card rounded-0">
        <div class="card-body p-4">
            <span class="small fw-bold text-secondary">ESPACE <?= $roleLabel ?></span>
            <h2 class="h4 my-3"><?= $estAdmin ? 'Administration de Trouve1Stage.' : ($estEntreprise ? 'Bienvenue dans votre espace entreprise.' : 'Prêt à trouver ta prochaine expérience ?') ?></h2>
            <p class="mb-0"><?= $estAdmin ? 'Gère les comptes étudiants et entreprises inscrits sur la plateforme.' : ($estEntreprise ? 'Ton compte entreprise est créé. Les prochaines fonctionnalités permettront de publier et gérer tes offres de stage.' : 'Ton compte étudiant est créé. Les prochaines fonctionnalités permettront de compléter ton profil et de consulter les offres de stage.') ?></p>
        </div>
    </section>

    <div class="row g-3 mt-2">
        <?php if ($estAdmin): ?>
            <div class="col-md-6">
                <article class="card rounded-0 border-dark h-100">
                    <div class="card-body">
                        <span class="small fw-bold text-secondary">ADMINISTRATION</span>
                        <h3 class="h5 mt-2">Gestion des comptes étudiants</h3>
                        <p class="text-secondary">Consulte, modifie ou supprime les comptes étudiants inscrits.</p>
                        <a class="btn btn-dark btn-sm rounded-0" href="index.php?action=administration&type=etudiant">Gérer les étudiants</a>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card rounded-0 border-dark h-100">
                    <div class="card-body">
                        <span class="small fw-bold text-secondary">ADMINISTRATION</span>
                        <h3 class="h5 mt-2">Gestion des comptes entreprises</h3>
                        <p class="text-secondary">Consulte, modifie ou supprime les comptes entreprises inscrits.</p>
                        <a class="btn btn-dark btn-sm rounded-0" href="index.php?action=administration&type=entreprise">Gérer les entreprises</a>
                    </div>
                </article>
            </div>
        <?php endif; ?>

        <div class="col-md-6">
            <article class="card rounded-0 h-100">
                <div class="card-body">
                    <h3 class="h5">Mon profil</h3>
                    <p class="text-secondary">Ton compte est créé avec l'adresse <?= e($utilisateur['Email']) ?>. Tu peux modifier ton mot de passe ou ton adresse e-mail.</p>
                    <a class="btn btn-outline-dark btn-sm rounded-0" href="index.php?action=profil">Gérer mon profil</a>
                </div>
            </article>
        </div>

        <div class="col-md-6">
            <article class="card rounded-0 h-100">
                <div class="card-body">
                    <h3 class="h5"><?= $estEntreprise ? 'Mes offres' : 'Offres de stage' ?></h3>
                    <p class="text-secondary"><?= $estEntreprise ? 'La publication des offres sera ajoutée dans un prochain sprint.' : 'Parcours les offres de stage de plusieurs sites au même endroit et filtre-les par mot-clé, ville, durée ou source.' ?></p>
                    <?php if ($estEntreprise): ?>
                        <span class="badge text-bg-light border rounded-0 fw-normal p-2">Prochain sprint</span>
                    <?php else: ?>
                        <a class="btn btn-outline-dark btn-sm rounded-0" href="index.php?action=offres">Voir les offres</a>
                    <?php endif; ?>
                </div>
            </article>
        </div>

        <?php if (!$estEntreprise): ?>
            <div class="col-md-6">
                <article class="card rounded-0 h-100">
                    <div class="card-body">
                        <h3 class="h5">Entreprises</h3>
                        <p class="text-secondary">Recherche les entreprises à contacter, même sans offre publiée, et filtre-les par téléphone, e-mail ou département.</p>
                        <a class="btn btn-outline-dark btn-sm rounded-0" href="index.php?action=entreprises">Rechercher une entreprise</a>
                    </div>
                </article>
            </div>
            <div class="col-md-6">
                <article class="card rounded-0 h-100">
                    <div class="card-body">
                        <h3 class="h5">Mes filtres</h3>
                        <p class="text-secondary">Retrouve, modifie ou supprime les filtres que tu as enregistrés pour la recherche d'entreprises.</p>
                        <a class="btn btn-outline-dark btn-sm rounded-0" href="index.php?action=filtres">Gérer mes filtres</a>
                    </div>
                </article>
            </div>
        <?php endif; ?>
    </div>
</main>
<script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>