<h1>Réserver un espace</h1>

<!-- erreurs de la validation JavaScript -->
<div id="erreursForm" class="alert alert-danger d-none"></div>

<form id="formReservation" action="?c=Reservation&a=enregistrer" method="post" novalidate
      data-tva="<?php echo htmlspecialchars(\App\Models\Reservation::TVA); ?>"
      data-prix-ecran="<?php echo htmlspecialchars(\App\Models\Reservation::PRIX_ECRAN); ?>"
      data-prix-cafe="<?php echo htmlspecialchars(\App\Models\Reservation::PRIX_CAFE); ?>">

    <div class="mb-3">
        <label for="espace_id" class="form-label">Espace</label>
        <select class="form-select" name="espace_id" id="espace_id" required>
            <option value="">-- Choisir un espace --</option>
            <?php foreach ($espaces as $espace) { ?>
                <option value="<?php echo (int) $espace['id']; ?>"
                        data-tarif="<?php echo htmlspecialchars($espace['tarif_horaire']); ?>"
                        <?php echo $espace['id'] == $espaceChoisi ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($espace['nom']); ?> (<?php echo (int) $espace['capacite']; ?> pers. - <?php echo htmlspecialchars($espace['tarif_horaire']); ?> € HT/h)
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="row">
        <div class="col mb-3">
            <label for="date_reservation" class="form-label">Date</label>
            <input type="date" class="form-control" name="date_reservation" id="date_reservation"
                   min="<?= date('Y-m-d', strtotime('tomorrow')) ?>" required>
        </div>
        <div class="col mb-3">
            <label for="duree" class="form-label">Durée</label>
            <select class="form-select" name="duree" id="duree" required>
                <?php for ($h = 1; $h <= 8; $h++) { ?>
                    <option value="<?php echo $h; ?>"><?php echo $h; ?> h</option>
                <?php } ?>
            </select>
        </div>
    </div>

    <p id="disponibilite" role="status" hidden></p>

    <div class="mb-3">
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="options[]" value="ecran" id="optEcran">
            <label class="form-check-label" for="optEcran">Écran (+<?php echo htmlspecialchars(\App\Models\Reservation::PRIX_ECRAN); ?> €)</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="options[]" value="cafe" id="optCafe">
            <label class="form-check-label" for="optCafe">Café (+<?php echo htmlspecialchars(\App\Models\Reservation::PRIX_CAFE); ?> €/h)</label>
        </div>
    </div>

    <!-- montant mis à jour en direct par scripts.js -->
    <div class="alert alert-info">
        Total estimé : <strong id="total">0,00</strong> € TTC
        <small>(HT : <span id="totalHT">0,00</span> € + TVA <?php echo htmlspecialchars(\App\Models\Reservation::TVA * 100); ?> %)</small>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary" id="enregistrer">Confirmer la réservation</button>
    </div>
</form>
<script src="./js/script.js" defer></script>
