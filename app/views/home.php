<main class="container pb-5">
    <h1 class="mb-4">Espaces de coworking</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="capacite" class="form-label">
                Capacité minimale (<output id="capacite-valeur" for="capacite"></output> personnes)
            </label>
            <input id="capacite" class="form-range" type="range"
                   min="1" max="<?= $capaciteMax ?>" value="1">
        </div>

        <div class="col-md-6">
            <label for="budget" class="form-label">
                Budget horaire maximal (<output id="budget-valeur" for="budget"></output>)
            </label>
            <input id="budget" class="form-range" type="range" min="0" step="0.01"
                   max="<?= (float) $tarifMax ?>" value="<?= (float) $tarifMax ?>">
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($espaces as $espace): ?>
            <div class="col-md-6 col-lg-4"
                 data-capacite="<?= (int) $espace['capacite'] ?>"
                 data-tarif="<?= (float) $espace['tarif_horaire'] ?>">
                <article class="card h-100 p-3">
                    <h2 class="h5"><?= htmlspecialchars($espace['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= (int) $espace['capacite'] ?> personnes</p>
                    <p><?= number_format((float) $espace['tarif_horaire'], 2, ',', ' ') ?> €/h</p>
                    <p class="mb-0"><?= htmlspecialchars($espace['equipements'], ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <p id="catalogue-vide" class="mt-3" role="status" hidden>
        Aucun espace ne correspond à ces critères.
    </p>
</main>

<script>
    const capacite = document.getElementById('capacite');
    const budget = document.getElementById('budget');
    const cartes = document.querySelectorAll('[data-capacite][data-tarif]');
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
</script>
