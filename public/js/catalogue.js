const capacite = document.getElementById('capacite');
const budget = document.getElementById('budget');
const cartes = document.querySelectorAll('.liste-espaces .carte-espace');
const messageVide = document.getElementById('catalogue-vide');
const capaciteValeur = document.getElementById('capacite-valeur');
const budgetValeur = document.getElementById('budget-valeur');

function filtrerEspaces() {
    const capaciteMin = capacite.valueAsNumber;
    const budgetMax = budget.valueAsNumber;
    let espaceVisible = false;

    capaciteValeur.value = capacite.value;
    budgetValeur.value = `${budgetMax.toFixed(2).replace('.', ',')} €/h`;

    for (const carte of cartes) {
        carte.hidden = Number(carte.dataset.capacite) < capaciteMin
            || Number(carte.dataset.tarif) > budgetMax;
        espaceVisible = espaceVisible || !carte.hidden;
    }

    messageVide.hidden = espaceVisible;
}

capacite.addEventListener('input', filtrerEspaces);
budget.addEventListener('input', filtrerEspaces);
filtrerEspaces();
