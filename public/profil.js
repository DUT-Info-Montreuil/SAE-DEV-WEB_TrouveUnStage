(function () {
    const actuel = document.getElementById('mot_de_passe_actuel');
    const dependants = document.querySelectorAll('[data-apres-mot-de-passe]');
    if (!actuel || dependants.length === 0) return;

    // Les champs « nouveau » restent inaccessibles tant que le mot de passe actuel est vide.
    function mettreAJour() {
        const rempli = actuel.value !== '';
        dependants.forEach(function (champ) { champ.disabled = !rempli; });
    }

    actuel.addEventListener('input', mettreAJour);
    actuel.addEventListener('change', mettreAJour);
    mettreAJour();
})();
