<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trouve1Stage — Le stage qui te correspond</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-sm bg-white border-bottom px-3 px-sm-5 py-3">
    <a class="navbar-brand m-0" href="index.php"><img src="images/logo.png" alt="Trouve1Stage" height="40"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
        <div class="navbar-nav ms-auto align-items-sm-center gap-sm-3">
            <a class="nav-link" href="index.php?action=offres">Offres</a>
            <a class="nav-link" href="index.php?action=entreprises">Entreprises</a>
            <a class="nav-link" href="index.php?action=connexion">Se connecter</a>
            <a class="btn btn-outline-dark btn-sm rounded-0" href="index.php?action=choixInscription">Créer un compte</a>
        </div>
    </div>
</nav>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <section class="card rounded-0 text-center">
                <div class="card-body p-4 p-md-5">
                    <h1 class="fs-2 mb-3">Bienvenue sur Trouve1Stage</h1>
                    <p class="col-lg-9 mx-auto text-secondary mb-4">Une plateforme qui facilite la rencontre entre les étudiants à la recherche d'un stage et les entreprises qui souhaitent accueillir des stagiaires.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a class="btn btn-outline-dark rounded-0 px-4" href="index.php?action=choixInscription">Créer un compte</a>
                        <a class="btn btn-outline-secondary rounded-0 px-4" href="index.php?action=connexion">Se connecter</a>
                        <a class="btn btn-outline-secondary rounded-0 px-4" href="index.php?action=offres">Voir les offres</a>
                        <a class="btn btn-outline-secondary rounded-0 px-4" href="index.php?action=entreprises">Voir les entreprises</a>
                    </div>
                </div>
            </section>
            <section class="row g-3 mt-1">
                <article class="col-md-6">
                    <div class="card rounded-0 h-100">
                        <div class="card-body">
                            <h2 class="h5">Étudiant</h2>
                            <p class="small mb-0">Crée ton compte pour préparer ta recherche de stage.</p>
                        </div>
                    </div>
                </article>
                <article class="col-md-6">
                    <div class="card rounded-0 h-100">
                        <div class="card-body">
                            <h2 class="h5">Entreprise</h2>
                            <p class="small mb-0">Crée ton espace pour accueillir des stagiaires.</p>
                        </div>
                    </div>
                </article>
            </section>
        </div>
    </div>
</main>
<footer class="text-center text-secondary small p-4">© <?= date('Y') ?> Trouve1Stage · Projet étudiant</footer>
<script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
