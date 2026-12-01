// Fenêtre de détail d'une entreprise : s'ouvre au clic sur une ligne du tableau.
(function () {
    const brut = document.getElementById('donnees-entreprises');
    const fenetre = document.getElementById('fiche');
    if (!brut || !fenetre) return;

    const parId = {};
    JSON.parse(brut.textContent).forEach(function (ent) { parId[ent.id] = ent; });

    // [libellé, clé dans les données, type d'affichage]
    const champs = [
        ['SIREN', 'siren', 'texte'],
        ['Siège', 'siege', 'texte'],
        ['Code postal', 'codePostal', 'texte'],
        ['Secteur (code NAF)', 'secteur', 'texte'],
        ['Département', 'departements', 'texte'],
        ['E-mail', 'email', 'email'],
        ['Téléphone', 'telephone', 'tel'],
        ['Site web', 'site', 'lien'],
        ['Page carrière', 'carriere', 'lien'],
        ['Google Maps', 'gmaps', 'lien']
    ];

    function lienSur(valeur) {
        return /^https?:\/\//i.test(valeur) ? valeur : null;
    }

    function creerValeur(valeur, type) {
        if (!valeur || !valeur.trim()) {
            const vide = document.createElement('span');
            vide.className = 'non-renseigne';
            vide.textContent = 'Non renseigné';
            return vide;
        }
        if (type === 'texte') return document.createTextNode(valeur);

        let href = null;
        if (type === 'lien') href = lienSur(valeur.trim());
        if (type === 'email') href = 'mailto:' + valeur.trim();
        if (type === 'tel') href = 'tel:' + valeur.replace(/\s+/g, '');
        if (!href) return document.createTextNode(valeur);

        const a = document.createElement('a');
        a.href = href;
        a.textContent = valeur;
        if (type === 'lien') {
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
        }
        return a;
    }

    function ouvrir(id) {
        const ent = parId[id];
        if (!ent) return;

        document.getElementById('fiche-titre').textContent = ent.nom;
        const liste = document.getElementById('fiche-infos');
        liste.textContent = '';

        champs.forEach(function (champ) {
            const dt = document.createElement('dt');
            dt.textContent = champ[0];
            const dd = document.createElement('dd');
            dd.appendChild(creerValeur(ent[champ[1]], champ[2]));
            liste.appendChild(dt);
            liste.appendChild(dd);
        });

        fenetre.showModal();
    }

    document.querySelectorAll('tr.ligne-cliquable').forEach(function (ligne) {
        ligne.addEventListener('click', function (ev) {
            if (ev.target.closest('a')) return; // un clic sur un lien ne doit pas ouvrir la fiche
            ouvrir(ligne.dataset.id);
        });
        ligne.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter') ouvrir(ligne.dataset.id);
        });
    });

    // Clic en dehors de la fenêtre = fermeture
    fenetre.addEventListener('click', function (ev) {
        if (ev.target === fenetre) fenetre.close();
    });
})();
