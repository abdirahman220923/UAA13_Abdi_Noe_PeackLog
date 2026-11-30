'use strict';

/*
 * Interactions d'affichage communes aux pages.
 * Le fichier est chargé avec defer par Views/base.php : les éléments HTML existent déjà.
 * Le JavaScript améliore le formulaire ; les validations et la sauvegarde restent en PHP.
 */
// Afficher seulement les champs des sports coches. Le PHP valide aussi ces choix.
document.querySelectorAll('[data-sport-toggle]').forEach((checkbox) => {
    // Associe la case du sport au bloc ayant le même code, par exemple "cycling".
    const fieldset = document.querySelector(`[data-sport-fields="${checkbox.dataset.sportToggle}"]`);
    // Les autres pages ne contiennent pas forcément ces blocs : ne rien faire dans ce cas.
    if (!fieldset) return;

    const updateFields = () => {
        // hidden masque le bloc ; disabled empêche l'envoi de ses valeurs et sa validation HTML.
        fieldset.hidden = !checkbox.checked;
        fieldset.disabled = !checkbox.checked;
        // La fréquence est obligatoire uniquement quand le sport correspondant est sélectionné.
        const frequency = fieldset.querySelector('input[name$="_frequency"]');
        if (frequency) frequency.required = checkbox.checked;
    };
    // Réagit aux clics, puis applique aussi l'état initial d'un profil déjà enregistré.
    checkbox.addEventListener('change', updateFields);
    updateFields();
});

// Aperçu de vitesse dans le formulaire d'activité : km / heures, sans valeur à saisir.
// Le PHP recalcule la vitesse de l'historique depuis la distance et la durée enregistrées.
const averageSpeedOutput = document.getElementById('average_speed');
if (averageSpeedOutput) {
    const distance = document.getElementById('distance_km');
    const hours = document.getElementById('duration_hours');
    const minutes = document.getElementById('duration_minutes');
    const updateAverageSpeed = () => {
        // Tant que la saisie est incomplète ou invalide, ne pas afficher une vitesse trompeuse.
        if ([distance, hours, minutes].some((field) => field.value === '' || !field.checkValidity())) {
            averageSpeedOutput.textContent = '— km/h';
            return;
        }
        const durationHours = Number(hours.value) + Number(minutes.value) / 60;
        averageSpeedOutput.textContent = durationHours > 0
            ? (Number(distance.value) / durationHours).toLocaleString('fr-BE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' km/h'
            : '— km/h';
    };
    [distance, hours, minutes].forEach((field) => field.addEventListener('input', updateAverageSpeed));
    updateAverageSpeed();
}
