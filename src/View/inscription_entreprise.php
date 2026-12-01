<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Inscription entreprise — Trouve1Stage</title><link rel="stylesheet" href="style.css"></head>
<body class="form-page">
<div class="form-wrap wide">
    <a class="back-home" href="index.php?action=choixInscription">← Choisir un autre profil</a>
    <div class="form-card">
        <a class="brand" href="index.php"><span class="brand-mark">T</span> Trouve1Stage</a>
        <div class="form-heading"><span class="eyebrow">ESPACE ENTREPRISE</span><h1>Présente ton entreprise.</h1><p>Crée le compte du responsable et renseigne les informations de l'entreprise.</p></div>
        <?php if ($erreur): ?><div class="alert error"><?= e($erreur) ?></div><?php endif; ?>
        <form action="index.php?action=traiterInscription" method="POST">
            <!-- Le type permet au traitement de créer les deux enregistrements liés. -->
            <input type="hidden" name="type_compte" value="entreprise">
            <h3 class="form-section-title">01 — Responsable du compte</h3>
            <div class="form-row">
                <div class="field"><label for="prenom">Prénom du responsable</label><input id="prenom" name="prenom" type="text" maxlength="50" required></div>
                <div class="field"><label for="nom">Nom du responsable</label><input id="nom" name="nom" type="text" maxlength="50" required></div>
            </div>
            <div class="form-row">
                <div class="field"><label for="email">E-mail de connexion</label><input id="email" name="email" type="email" maxlength="100" required></div>
                <div class="field"><label for="telephone">Téléphone</label><input id="telephone" name="telephone" type="tel" maxlength="20" placeholder="06 12 34 56 78"></div>
            </div>
            <div class="field"><label for="mot_de_passe">Mot de passe</label><input id="mot_de_passe" name="mot_de_passe" type="password" required></div>
            <h3 class="form-section-title">02 — Informations de l'entreprise</h3>
            <div class="form-row">
                <div class="field"><label for="entreprise">Nom de l'entreprise</label><input id="entreprise" name="entreprise" type="text" maxlength="50" required></div>
                <div class="field"><label for="siren">Numéro SIREN</label><input id="siren" name="siren" type="text" inputmode="numeric" pattern="[0-9]{9}" maxlength="9" placeholder="9 chiffres" required></div>
            </div>
            <div class="form-row">
                <div class="field"><label for="siege">Ville du siège</label><input id="siege" name="siege" type="text" maxlength="100" required></div>
                <div class="field"><label for="code_postal">Code postal</label><input id="code_postal" name="code_postal" type="text" inputmode="numeric" maxlength="10" required></div>
            </div>
            <div class="form-row">
                <div class="field"><label for="code_naf">Code NAF</label><select id="code_naf" name="code_naf" required><option value="">Choisir un code</option><?php foreach ($codes as $code): ?><option value="<?= e($code['Code']) ?>"><?= e($code['Code'] . ' — ' . $code['Libellé']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label for="site">Site internet (facultatif)</label><input id="site" name="site" type="url" maxlength="255" placeholder="https://..."></div>
            </div>
            <div class="field"><label for="carriere">Page carrière (facultatif)</label><input id="carriere" name="carriere" type="url" maxlength="255" placeholder="https://..."></div>
            <button class="btn btn-full" type="submit">Créer le compte entreprise <span>→</span></button>
        </form>
        <p class="auth-switch">Déjà inscrit ? <a href="index.php?action=connexion">Se connecter</a></p>
    </div>
</div>
</body>
</html>