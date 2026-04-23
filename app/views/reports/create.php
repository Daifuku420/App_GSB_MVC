<div class="container">
    <h1>Saisie d'un Nouveau Compte-Rendu de Visite</h1>

    <?php if (!empty($_SESSION['error_message'])): ?>
        <div class="alert-error" style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/reports/store" method="POST" id="cr-form">

        <div class="form-section">
            <h3>1. Informations de la Visite</h3>

            <div class="form-group">
                <label for="date_visite">Date de Visite</label>
                <input type="date" id="date_visite" name="date_visite"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="praticien">Praticien du Cabinet</label>
                <select id="praticien" name="pra_num" required>
                    <option value="">-- Sélectionner un praticien --</option>
                    <?php foreach ($praticiens as $praticien): ?>
                        <option value="<?= htmlspecialchars($praticien['pra_num']) ?>">
                            <?= htmlspecialchars($praticien['pra_nom'] . ' (' . $praticien['pra_ville'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <input type="checkbox" id="remplacant_check" name="remplacant_check"
                       onclick="toggleRemplacant()">
                <label for="remplacant_check" style="display: inline;">
                    La personne visitée était un Remplaçant ?
                </label>
            </div>

            <div class="form-group" id="remplacant_field" style="display: none;">
                <label for="remplacant_nom">Nom de la personne visitée (remplaçant)</label>
                <input type="text" id="remplacant_nom" name="remplacant_nom">
            </div>

            <div class="form-group">
                <label for="motif">Motif de la Visite</label>
                <select id="motif" name="motif" onchange="toggleAutreMotif()" required>
                    <option value="">Sélectionner un motif</option>
                    <option value="periodicite">Périodicité (6-8 mois)</option>
                    <option value="nouveaute">Nouveauté / Actualisation</option>
                    <option value="remontage">Remontage (Baisse prescription / Hésitation)</option>
                    <option value="sollicitation">Sollicitation Praticien</option>
                    <option value="autre">Autre (à préciser ci-dessous)</option>
                </select>
            </div>

            <div class="form-group" id="autre_motif_field" style="display: none;">
                <label for="precision_motif">Précision du motif "Autre"</label>
                <textarea id="precision_motif" name="precision_motif" rows="2"></textarea>
            </div>
        </div>

        <div class="form-section">
            <h3>2. Produits et Échantillons</h3>

            <div class="form-group">
                <label for="produits_presentes">Produits Présentés :</label>
                <select id="produits_presentes" name="produits_presentes[]" multiple size="6">
                    <?php foreach ($medicaments as $medicament): ?>
                        <option value="<?= htmlspecialchars($medicament['med_depotlegal']) ?>">
                            <?= htmlspecialchars($medicament['med_nomcommercial']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small>Maintenez CTRL/CMD pour sélectionner plusieurs produits.</small>
            </div>

            <div class="form-group">
                <label>Échantillons Offerts</label>
                <p>Cochez les produits pour lesquels un échantillon a été donné (quantité = 1).</p>
                <div id="echantillons_list">
                    <?php foreach ($medicaments as $medicament): ?>
                        <div class="echantillon-item">
                            <input type="checkbox"
                                   id="ech_<?= htmlspecialchars($medicament['med_depotlegal']) ?>"
                                   name="echantillons[]"
                                   value="<?= htmlspecialchars($medicament['med_depotlegal']) ?>">
                            <label for="ech_<?= htmlspecialchars($medicament['med_depotlegal']) ?>">
                                <?= htmlspecialchars($medicament['med_nomcommercial']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3>3. Bilan et Évaluation</h3>

            <div class="form-group">
                <label for="coef_confiance">
                    Coefficient de Confiance *
                    <span class="info-icon"
                          title="Évaluez la confiance du médecin à prescrire nos produits (génériques, etc.).">i</span>
                </label>
                <input type="number" id="coef_confiance" name="coef_confiance"
                       step="0.1" min="0" required>
            </div>

            <div class="form-group">
                <label for="bilan">Bilan de la Visite *</label>
                <textarea id="bilan" name="bilan" rows="5"
                          placeholder="Évaluation de l'impact, observations sur la concurrence, etc."
                          required></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le Compte-Rendu</button>
    </form>
</div>

<script>
function toggleRemplacant() {
    const cb    = document.getElementById('remplacant_check');
    const field = document.getElementById('remplacant_field');
    field.style.display = cb.checked ? 'block' : 'none';
}
function toggleAutreMotif() {
    const sel   = document.getElementById('motif');
    const field = document.getElementById('autre_motif_field');
    field.style.display = sel.value === 'autre' ? 'block' : 'none';
}
</script>
