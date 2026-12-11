const listeReservations = document.getElementById('liste-reservations');
const messageAnnulation = document.getElementById('message-annulation');
listeReservations.addEventListener('submit', (evenement) => {
    evenement.preventDefault();
    const formulaire = evenement.target;
    const bouton = formulaire.querySelector('button');
    if (bouton.disabled) {
        return;
    }
    bouton.disabled = true;
    messageAnnulation.hidden = true;

    return fetch(formulaire.action, {
        method: 'POST',
        body: new FormData(formulaire),
    })
        .then((reponse) => reponse.json().then((resultat) => ({ ok: reponse.ok, resultat })))
        .then(({ ok, resultat }) => {
            if (!ok || !resultat.annulee) {
                messageAnnulation.textContent = resultat.erreur || 'Annulation impossible.';
                return;
            }

            formulaire.closest('tr').remove();
            if (!listeReservations.querySelector('tr')) {
                document.getElementById('tableau-reservations').hidden = true;
                document.getElementById('reservations-vides').hidden = false;
            }
            messageAnnulation.textContent = 'Réservation annulée.';
        })
        .catch(() => {
            messageAnnulation.textContent = 'Impossible de confirmer l’annulation.';
        })
        .finally(() => {
            bouton.disabled = false;
            messageAnnulation.hidden = false;
        });
});
