<div class="container">
    <h1>Gestion des Médicaments</h1>
    <p><a href="<?= BASE_URL ?>/admin">&larr; Retour au panneau d'administration</a></p>

    <div class="resource-nav" style="margin-bottom: 20px;">
        <a href="<?= BASE_URL ?>/practitioners" class="btn">Gérer les Praticiens</a>
        <a href="<?= BASE_URL ?>/medicaments" class="btn btn-primary">Gérer les Médicaments</a>
    </div>

    <?php if ($message): ?>
        <div class="alert-<?= $message_type === 'success' ? 'success' : 'error' ?>"
             style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h3>Ajouter un nouveau médicament</h3>
        <form action="<?= BASE_URL ?>/medicaments/store" method="POST"
              class="filter-form" style="align-items: start;">
            <div class="form-group">
                <label>Dépôt Légal</label>
                <input type="text" name="med_depotlegal" required>
            </div>
            <div class="form-group">
                <label>Nom Commercial</label>
                <input type="text" name="med_nomcommercial" required>
            </div>
            <div class="form-group">
                <label>Famille</label>
                <select name="fam_code" required>
                    <option value="">-- Sélectionner --</option>
                    <?php foreach ($familles as $famille): ?>
                        <option value="<?= htmlspecialchars($famille['fam_code']) ?>">
                            <?= htmlspecialchars($famille['fam_libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Composition</label>
                <textarea name="med_composition" rows="2"></textarea>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Effets</label>
                <textarea name="med_effets" rows="2"></textarea>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Contre-indications</label>
                <textarea name="med_contreindic" rows="2"></textarea>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>

    <h2 style="margin-top: 30px;">Liste des Médicaments Actuels</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Dépôt Légal</th><th>Nom Commercial</th><th>Famille</th>
                    <th>Effets</th><th>Contre-indications</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($medicaments)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">
                            Aucun médicament trouvé dans la base de données.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($medicaments as $medicament): ?>
                        <tr>
                            <td><?= htmlspecialchars($medicament['med_depotlegal']) ?></td>
                            <td><?= htmlspecialchars($medicament['med_nomcommercial']) ?></td>
                            <td><?= htmlspecialchars($medicament['fam_libelle'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($medicament['med_effets'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($medicament['med_contreindic'] ?? 'N/A') ?></td>
                            <td>
                                <form action="<?= BASE_URL ?>/medicaments/<?= urlencode($medicament['med_depotlegal']) ?>/delete"
                                      method="POST"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce médicament ?');">
                                    <button type="submit" class="btn"
                                            style="background-color: #dc3545; color: white;">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
