'use strict';

// Affiche les champs de niveau et de fréquence du sport coché.
function afficherChampsSport(caseSport) {
    const idSport = caseSport.getAttribute('data-sport-toggle');
    const champsSport = document.querySelector('[data-sport-fields="' + idSport + '"]');

    if (!champsSport) {
        return;
    }

    if (caseSport.checked) {
        champsSport.hidden = false;
        champsSport.disabled = false;
    } else {
        champsSport.hidden = true;
        champsSport.disabled = true;
    }
}

const casesSports = document.querySelectorAll('[data-sport-toggle]');

for (let i = 0; i < casesSports.length; i++) {
    afficherChampsSport(casesSports[i]);

    casesSports[i].addEventListener('change', function () {
        afficherChampsSport(this);
    });
}

// La vitesse affichée dans le formulaire est un aperçu. PHP la recalcule à l'enregistrement.
function afficherVitesseMoyenne() {
    const distance = document.getElementById('distance_km');
    const heures = document.getElementById('duration_hours');
    const minutes = document.getElementById('duration_minutes');
    const affichageVitesse = document.getElementById('average_speed');

    if (!distance || !heures || !minutes || !affichageVitesse) {
        return;
    }

    if (distance.value === '' || heures.value === '' || minutes.value === '') {
        affichageVitesse.textContent = '— km/h';
        return;
    }

    if (!distance.checkValidity() || !heures.checkValidity() || !minutes.checkValidity()) {
        affichageVitesse.textContent = '— km/h';
        return;
    }

    const dureeEnHeures = Number(heures.value) + Number(minutes.value) / 60;

    if (dureeEnHeures > 0) {
        const vitesse = Number(distance.value) / dureeEnHeures;
        const vitesseAffichee = vitesse.toLocaleString('fr-BE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        affichageVitesse.textContent = vitesseAffichee + ' km/h';
    } else {
        affichageVitesse.textContent = '— km/h';
    }
}

const affichageVitesse = document.getElementById('average_speed');

if (affichageVitesse) {
    document.getElementById('distance_km').addEventListener('input', afficherVitesseMoyenne);
    document.getElementById('duration_hours').addEventListener('input', afficherVitesseMoyenne);
    document.getElementById('duration_minutes').addEventListener('input', afficherVitesseMoyenne);

    afficherVitesseMoyenne();
}
