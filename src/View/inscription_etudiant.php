<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Inscription étudiant — Trouve1Stage</title><link rel="stylesheet" href="style.css"></head>
<body class="form-page">
<div class="form-wrap">
    <a class="back-home" href="index.php?action=choixInscription">← Choisir un autre profil</a>
    <div class="form-card">
        <a class="brand" href="index.php"><span class="brand-mark">T</span> Trouve1Stage</a>
        <div class="form-heading"><span class="eyebrow">ESPACE ÉTUDIANT</span><h1>Crée ton compte.</h1><p>Renseigne tes informations pour rejoindre Trouve1Stage.</p></div>
        <?php if ($erreur): ?><div class="alert error"><?= e($erreur) ?></div><?php endif; ?>
        <form action="index.php?action=traiterInscription" method="POST">
            <!-- Le champ caché indique au traitement PHP qu'il s'agit d'un compte étudiant. -->
            <input type="hidden" name="type_compte" value="etudiant">
            <div class="form-row">
                <div class="field"><label for="prenom">Prénom</label><input id="prenom" name="prenom" type="text" maxlength="50" placeholder="Ex. Amine" required></div>
                <div class="field"><label for="nom">Nom</label><input id="nom" name="nom" type="text" maxlength="50" placeholder="Ex. Martin" required></div>
            </div>
            <div class="field"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" maxlength="100" placeholder="toi@exemple.fr" required></div>
            <div class="field"><label for="mot_de_passe">Mot de passe</label><input id="mot_de_passe" name="mot_de_passe" type="password" placeholder="Ton mot de passe" required></div>
            <button class="btn btn-full" type="submit">Créer mon compte <span>→</span></button>
        </form>
        <p class="auth-switch">Déjà inscrit ? <a href="index.php?action=connexion">Se connecter</a></p>
    </div>
</div>
</body>
</html>