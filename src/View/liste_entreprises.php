<?php
/**
 * Variables : $filtres, $entreprises, $nombre, $departements
 */
$titrePage = 'Recherche d\'entreprises';

// Données complètes des fiches, lues par script.js pour la fenêtre de détail
$fiches = array_map(fn($ent) => $ent->versFiche(), $entreprises);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trouve1Stage - <?= e($titrePage) ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="entete">
    <img src="images/logo.png" alt="Trouve1Stage" id="logo">
</header>

<main class="conteneur">
    <form method="get" action="index.php" class="filtres">
        <input type="hidden" name="page" value="entreprises">

        <h2>Filtres de recherche</h2>

        <div class="filtres-cases">
            <label><input type="checkbox" name="tel" value="1" <?= $filtres['tel'] ? 'checked' : '' ?>> Avec téléphone</label>
            <label><input type="checkbox" name="email" value="1" <?= $filtres['email'] ? 'checked' : '' ?>> Avec e-mail</label>
            <label><input type="checkbox" name="carriere" value="1" <?= $filtres['carriere'] ? 'checked' : '' ?>> Page carrière</label>
            <label><input type="checkbox" name="site" value="1" <?= $filtres['site'] ? 'checked' : '' ?>> Site web</label>
            <label><input type="checkbox" name="gmaps" value="1" <?= $filtres['gmaps'] ? 'checked' : '' ?>> Lien Google Maps</label>
        </div>

        <div class="filtres-dept">
            <label for="departement">Département :</label>
            <select name="departement" id="departement">
                <option value="">Tous</option>
                <?php foreach ($departements as $d): ?>
                    <option value="<?= e($d['code']) ?>" <?= $filtres['departement'] === $d['code'] ? 'selected' : '' ?>>
                        <?= e($d['code']) ?> - <?= e($d['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filtres-actions">
            <button type="submit">Rechercher</button>
            <a href="<?= e(url('entreprises')) ?>">Réinitialiser</a>
        </div>
    </form>

    <section class="resultats">
        <h2>Résultats (<?= (int) $nombre ?> entreprise<?= $nombre > 1 ? 's' : '' ?> trouvée<?= $nombre > 1 ? 's' : '' ?>)</h2>

        <?php if ($nombre === 0): ?>
            <p class="vide">Aucune entreprise ne correspond à votre recherche.</p>
        <?php else: ?>
            <p class="aide">Cliquez sur une entreprise pour voir toutes ses informations.</p>
            <div class="table-defilante">
                <table>
                    <thead>
                    <tr>
                        <th>Entreprise</th>
                        <th>Secteur</th>
                        <th>Département</th>
                        <th>E-mail</th>
                        <th>Téléphone</th>
                        <th>Site</th>
                        <th>Page carrière</th>
                        <th>Google Maps</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($entreprises as $ent): ?>
                        <tr class="ligne-cliquable" data-id="<?= (int) $ent->id ?>" tabindex="0">
                            <td class="nom"><?= e($ent->nom) ?></td>
                            <td><?= e($ent->codeNaf) ?></td>
                            <td><?= e(implode(', ', $ent->departements)) ?></td>
                            <td><?= estRenseigne($ent->email) ? e($ent->email) : '—' ?></td>
                            <td><?= estRenseigne($ent->telephone) ? e($ent->telephone) : '—' ?></td>
                            <td><?= lienExterne($ent->site) ?></td>
                            <td><?= lienExterne($ent->lienPageCarriere) ?></td>
                            <td><?= lienExterne($ent->lienGmaps) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- Fenêtre de détail d'une entreprise (remplie par script.js) -->
<dialog id="fiche">
    <form method="dialog" class="fiche-fermer">
        <button type="submit" aria-label="Fermer">✕</button>
    </form>
    <h2 id="fiche-titre"></h2>
    <dl id="fiche-infos"></dl>
</dialog>

<script type="application/json" id="donnees-entreprises"><?=
    json_encode($fiches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)
?></script>
</body>
</html>
