'use strict';

// Point d'entree des interactions communes. Aucun traitement metier ici.

// Associe les cases des sports du catalogue à leurs champs de niveau et fréquence.
document.querySelectorAll('[data-sport-toggle]').forEach((checkbox) => {
    const fields = document.querySelector(`[data-sport-fields="${checkbox.dataset.sportToggle}"]`);
    if (!fields) return;
    const update = () => { fields.hidden = !checkbox.checked; fields.disabled = !checkbox.checked; };
    checkbox.addEventListener('change', update);
    update();
});

// Aperçu uniquement : la valeur est recalculée par PHP avant l'écriture du détail cycliste.
const speed = document.getElementById('average_speed');
if (speed) {
    const inputs = ['distance_km', 'duration_hours', 'duration_minutes'].map((id) => document.getElementById(id));
    const update = () => {
        if (inputs.some((input) => input.value === '' || !input.checkValidity())) { speed.textContent = '— km/h'; return; }
        const hours = Number(inputs[1].value) + Number(inputs[2].value) / 60;
        speed.textContent = hours > 0 ? (Number(inputs[0].value) / hours).toLocaleString('fr-BE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' km/h' : '— km/h';
    };
    inputs.forEach((input) => input.addEventListener('input', update));
    update();
}
