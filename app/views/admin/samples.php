<div class="container">
    <h1>Suivi des Échantillons Distribués</h1>
    <p><a href="<?= BASE_URL ?>/admin">&larr; Retour au panneau d'administration</a></p>

    <div class="form-section">
        <h3>Filtrer les résultats</h3>

        <?php if ($error_message): ?>
            <div class="alert-error" style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/admin/samples" method="GET" class="filter-form">
            <div class="form-group">
                <label for="date_debut">Date de début</label>
                <input type="date" id="date_debut" name="date_debut"
                       value="<?= htmlspecialchars($filters['date_debut'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="date_fin">Date de fin</label>
                <input type="date" id="date_fin" name="date_fin"
                       value="<?= htmlspecialchars($filters['date_fin'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="vis_matricule">Visiteur</label>
                <select id="vis_matricule" name="vis_matricule">
                    <option value="">Tous</option>
                    <?php foreach ($all_visitors as $visitor): ?>
                        <option value="<?= htmlspecialchars($visitor['vis_matricule']) ?>"
                            <?= ($filters['vis_matricule'] ?? '') == $visitor['vis_matricule'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($visitor['vis_prenom'] . ' ' . $visitor['vis_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="pra_num">Praticien</label>
                <select id="pra_num" name="pra_num">
                    <option value="">Tous</option>
                    <?php foreach ($all_praticiens as $praticien): ?>
                        <option value="<?= htmlspecialchars($praticien['pra_num']) ?>"
                            <?= ($filters['pra_num'] ?? '') == $praticien['pra_num'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($praticien['pra_prenom'] . ' ' . $praticien['pra_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="med_depotlegal">Médicament</label>
                <select id="med_depotlegal" name="med_depotlegal">
                    <option value="">Tous</option>
                    <?php foreach ($all_medicaments as $medicament): ?>
                        <option value="<?= htmlspecialchars($medicament['med_depotlegal']) ?>"
                            <?= ($filters['med_depotlegal'] ?? '') == $medicament['med_depotlegal'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($medicament['med_nomcommercial']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Visiteur</th>
                    <th>Praticien</th>
                    <th>Médicament</th>
                    <th>Quantité</th>
                    <th>Rapport</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($echantillons_distribues)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">
                            Aucun échantillon trouvé pour les critères sélectionnés.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($echantillons_distribues as $echantillon): ?>
                        <tr>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($echantillon['rap_date']))) ?></td>
                            <td><?= htmlspecialchars($echantillon['visiteur_prenom'] . ' ' . $echantillon['visiteur_nom']) ?></td>
                            <td><?= htmlspecialchars($echantillon['praticien_prenom'] . ' ' . $echantillon['praticien_nom']) ?></td>
                            <td><?= htmlspecialchars($echantillon['med_nomcommercial']) ?></td>
                            <td><?= htmlspecialchars($echantillon['off_qte']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/reports/<?= $echantillon['rap_num'] ?>" class="btn">
                                    Voir CR
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const start = document.getElementById('date_debut');
    const end   = document.getElementById('date_fin');
    if (start && end) {
        start.addEventListener('change', function () {
            if (this.value) end.min = this.value;
        });
    }
});
</script>
