<div class="container">
    <h1>Gestion des Praticiens</h1>
    <p><a href="<?= BASE_URL ?>/admin">&larr; Retour au panneau d'administration</a></p>

    <div class="resource-nav" style="margin-bottom: 20px;">
        <a href="<?= BASE_URL ?>/practitioners" class="btn btn-primary">Gérer les Praticiens</a>
        <a href="<?= BASE_URL ?>/medicaments" class="btn">Gérer les Médicaments</a>
    </div>

    <?php if ($message): ?>
        <div class="alert-<?= $message_type === 'success' ? 'success' : 'error' ?>"
             style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h3>Ajouter un nouveau praticien</h3>
        <form action="<?= BASE_URL ?>/practitioners/store" method="POST" class="filter-form">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="pra_nom" required>
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="pra_prenom" required>
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="pra_adresse" required>
            </div>
            <div class="form-group">
                <label>CP</label>
                <input type="text" name="pra_cp" required>
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="pra_ville" required>
            </div>
            <div class="form-group">
                <label>Coef. Confiance</label>
                <input type="number" step="0.1" min="0" name="pra_coefconfiance" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </form>
    </div>

    <h2 style="margin-top: 30px;">Liste des Praticiens Actuels</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nom</th><th>Prénom</th><th>Adresse</th><th>CP</th>
                    <th>Ville</th><th>Coef.Conf</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($praticiens)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">
                            Aucun praticien trouvé dans la base de données.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($praticiens as $praticien): ?>
                        <tr>
                            <td><?= htmlspecialchars($praticien['pra_nom']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_prenom']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_adresse']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_cp']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_ville']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_coefconfiance']) ?></td>
                            <td>
                                <form action="<?= BASE_URL ?>/practitioners/<?= $praticien['pra_num'] ?>/delete"
                                      method="POST"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce praticien ? Cette action est irréversible.');">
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
