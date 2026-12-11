// Écoute le chargement du DOM
document.addEventListener('DOMContentLoaded', () => {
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
    let TVA = parseFloat(form.dataset.tva);
    let PRIX_ECRAN = parseFloat(form.dataset.prixEcran);
    let PRIX_CAFE = parseFloat(form.dataset.prixCafe);
    const disponibilite = document.getElementById('disponibilite');
    let demandeDisponibilite;
    async function verifierDisponibilite() {
        demandeDisponibilite?.abort();
        if (!selectEspace.value || !inputDate.value || !inputDate.validity.valid) {
            disponibilite.hidden = true;
            return;
        }
        demandeDisponibilite = new AbortController();
        const signal = demandeDisponibilite.signal;
        disponibilite.hidden = false;
        disponibilite.textContent = 'Vérification en cours…';
        const parametres = new URLSearchParams({
            c: 'Reservation',
            a: 'disponibilite',
            espace_id: selectEspace.value,
            date_reservation: inputDate.value,
        });
        try {
            const reponse = await fetch(`?${parametres}`, { signal });
            const resultat = await reponse.json();
            if (!signal.aborted) {
                disponibilite.textContent = reponse.ok
                    ? (resultat.disponible ? 'Disponible' : 'Déjà réservé')
                    : resultat.erreur;
            }
        } catch {
            if (!signal.aborted) {
                disponibilite.textContent = 'Impossible de vérifier la disponibilité.';
            }
        }
    }
    selectEspace.addEventListener('change', verifierDisponibilite);
    inputDate.addEventListener('change', verifierDisponibilite);
    verifierDisponibilite();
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
    selectEspace.addEventListener('change', calculerDevis);
    selectDuree.addEventListener('change', calculerDevis);
    optEcran.addEventListener('change', calculerDevis);
    optCafe.addEventListener('change', calculerDevis);
    calculerDevis();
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
            event.preventDefault();
            divErreurs.textContent = erreurs.join(' ');
            divErreurs.classList.remove('d-none');
        }
    });
});
