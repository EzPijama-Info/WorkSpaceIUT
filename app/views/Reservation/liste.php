<main>
    <h1>Mes réservations</h1>
    <p id="message-annulation" role="status" hidden></p>
    <p id="reservations-vides" <?= $reservations ? 'hidden' : '' ?>>Vous n’avez aucune réservation.</p>

    <?php if ($reservations): ?>
        <div class="table-responsive" id="tableau-reservations">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th scope="col">Espace</th>
                    <th scope="col">Date</th>
                    <th scope="col">Durée</th>
                    <th scope="col">Total TTC</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody id="liste-reservations">
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td><?= htmlspecialchars($reservation['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($reservation['date_reservation'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $reservation['duree'] ?> h</td>
                        <td><?= number_format((float) $reservation['prix_total'], 2, ',', ' ') ?> €</td>
                        <td>
                            <form method="post" action="?c=Reservation&amp;a=annuler">
                                <input type="hidden" name="id" value="<?= (int) $reservation['id'] ?>">
                                <input type="hidden" name="jeton" value="<?= htmlspecialchars($jetonAnnulation, ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-outline-danger">Annuler</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <script src="./js/reservations.js" defer></script>
    <?php endif; ?>
</main>
