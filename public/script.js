// Écoute le chargement du DOM
document.addEventListener('DOMContentLoaded', () => {

    // le formulaire n'existe que sur la page de réservation
    let form = document.getElementById('formReservation');
    if (!form) {
        return;
    }

    let selectEspace = document.getElementById('espace_id');
    let inputDate = document.getElementById('date_reservation');
    let selectDuree = document.getElementById('duree');
    let optEcran = document.getElementById('optEcran');
    let optCafe = document.getElementById('optCafe');
    let divErreurs = document.getElementById('erreursForm');

    // tarifs lus dans les attributs data-* du formulaire (générés par PHP : une seule source de vérité)
    let TVA = parseFloat(form.dataset.tva);
    let PRIX_ECRAN = parseFloat(form.dataset.prixEcran);
    let PRIX_CAFE = parseFloat(form.dataset.prixCafe);

    // la date minimale est demain (date strictement future)
    let demain = new Date();
    demain.setDate(demain.getDate() + 1);
    inputDate.min = demain.toISOString().slice(0, 10);

    // Simulateur : même formule que Reservation::calculerPrix() en PHP
    function calculerDevis() {
        let option = selectEspace.options[selectEspace.selectedIndex];
        let tarif = option.dataset.tarif ? parseFloat(option.dataset.tarif) : 0;
        let duree = parseInt(selectDuree.value, 10);

        let ht = tarif * duree;
        if (optEcran.checked) {
            ht += PRIX_ECRAN;
        }
        if (optCafe.checked) {
            ht += PRIX_CAFE * duree;
        }

        document.getElementById('totalHT').textContent = ht.toFixed(2).replace('.', ',');
        document.getElementById('total').textContent = (ht * (1 + TVA)).toFixed(2).replace('.', ',');
    }

    // le devis se met à jour dès qu'un champ concerné change
    selectEspace.addEventListener('change', calculerDevis);
    selectDuree.addEventListener('change', calculerDevis);
    optEcran.addEventListener('change', calculerDevis);
    optCafe.addEventListener('change', calculerDevis);
    calculerDevis(); // calcul initial (salle présélectionnée)

    // Validation côté client : champs requis + date future
    form.addEventListener('submit', (event) => {
        let erreurs = [];

        if (selectEspace.value === '') {
            erreurs.push('Choisissez un espace.');
        }
        if (inputDate.value === '') {
            erreurs.push('Choisissez une date.');
        } else if (inputDate.value < inputDate.min) {
            erreurs.push('La date doit être dans le futur.');
        }

        if (erreurs.length > 0) {
            // on bloque l'envoi (le contrôleur PHP revérifie de toute façon)
            event.preventDefault();
            divErreurs.textContent = erreurs.join(' ');
            divErreurs.classList.remove('d-none');
        }
    });
});