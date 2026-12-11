<main class="catalogue-espaces">
    <h1>Accueil</h1>

    <div class="filtres-catalogue">
        <div>
            <label for="capacite">
                Capacité minimale (<output id="capacite-valeur" for="capacite"></output> personnes)
            </label>
            <input id="capacite" type="range" min="1" max="<?= $capaciteMax ?>" value="1">
        </div>

        <div>
            <label for="budget">
                Budget horaire maximal (<output id="budget-valeur" for="budget"></output>)
            </label>
            <input id="budget" type="range" min="0" step="0.01" max="<?= $tarifMax ?>" value="<?= $tarifMax ?>">
        </div>
    </div>

    <div class="liste-espaces">
        <?php foreach ($espaces as $espace): ?>
            <div class="carte-espace col"
                 data-capacite="<?= (int) $espace['capacite'] ?>"
                 data-tarif="<?= (float) $espace['tarif_horaire'] ?>">
                <article class="card h-100">
                    <div class="card-body">
                        <h2 class="card-title h5"><?= htmlspecialchars($espace['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="card-text"><?= (int) $espace['capacite'] ?> personnes</p>
                        <p class="card-text"><?= number_format((float) $espace['tarif_horaire'], 2, ',', ' ') ?> €/h</p>
                        <p class="card-text"><?= htmlspecialchars($espace['equipements'], ENT_QUOTES, 'UTF-8') ?></p>
                        <a class="btn btn-outline-primary" href="?c=Reservation&amp;a=ajouter&amp;id=<?= (int) $espace['id'] ?>">Réserver</a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <p id="catalogue-vide" class="mt-3" role="status" hidden>
        Aucun espace ne correspond à ces critères.
    </p>
</main>
<script src="./js/catalogue.js" defer></script>
