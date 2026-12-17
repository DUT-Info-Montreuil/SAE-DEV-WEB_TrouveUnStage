<?php
// En-tête commun aux pages d'authentification (même logo que la page des entreprises).
?>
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
            <a class="nav-link" href="index.php?action=choixInscription">Créer un compte</a>
        </div>
    </div>
</nav>
