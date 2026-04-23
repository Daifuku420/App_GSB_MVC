<?php
function create_excerpt(string $text, int $length = 100): string {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}
?>
<div class="container">
    <h1>Consultation des Comptes-Rendus (Global)</h1>

    <div class="form-section">
        <h3>Filtrer les résultats</h3>
        <form action="<?= BASE_URL ?>/reports/admin" method="GET" class="filter-form">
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
                <label for="pra_num">Praticien</label>
                <select id="pra_num" name="pra_num">
                    <option value="">Tous les praticiens</option>
                    <?php foreach ($all_praticiens as $praticien): ?>
                        <option value="<?= htmlspecialchars($praticien['pra_num']) ?>"
                            <?= ($filters['pra_num'] ?? '') == $praticien['pra_num'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($praticien['pra_nom'] . ' (' . $praticien['pra_ville'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="reg_code">Région</label>
                <select id="reg_code" name="reg_code">
                    <option value="">Toutes les régions</option>
                    <?php foreach ($all_regions as $region): ?>
                        <option value="<?= htmlspecialchars($region['reg_code']) ?>"
                            <?= ($filters['reg_code'] ?? '') == $region['reg_code'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($region['reg_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="vis_matricule">Visiteur</label>
                <select id="vis_matricule" name="vis_matricule">
                    <option value="">Tous les visiteurs</option>
                    <?php foreach ($all_visitors as $visitor): ?>
                        <option value="<?= htmlspecialchars($visitor['vis_matricule']) ?>"
                            <?= ($filters['vis_matricule'] ?? '') == $visitor['vis_matricule'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($visitor['vis_prenom'] . ' ' . $visitor['vis_nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </form>

        <div class="form-group" style="margin-top: 15px;">
            <form action="<?= BASE_URL ?>/admin/export-csv" method="GET">
                <button type="submit" class="btn btn-success">Export CSV</button>
            </form>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Visiteur</th>
                    <th>Date Visite</th>
                    <th>Praticien</th>
                    <th>Motif</th>
                    <th>Bilan (Extrait)</th>
                    <th>Coefficient Confiance</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rapports)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">
                            Aucun compte-rendu trouvé pour les critères sélectionnés.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rapports as $rapport): ?>
                        <tr>
                            <td><?= htmlspecialchars($rapport['vis_prenom'] . ' ' . $rapport['vis_nom']) ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($rapport['rap_date']))) ?></td>
                            <td><?= htmlspecialchars($rapport['pra_nom'] . ' (' . $rapport['pra_ville'] . ')') ?></td>
                            <td><?= htmlspecialchars(ucfirst($rapport['rap_motif'])) ?></td>
                            <td><?= htmlspecialchars(create_excerpt($rapport['rap_bilan'])) ?></td>
                            <td><?= htmlspecialchars($rapport['rap_coefconfiance']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/reports/<?= $rapport['rap_num'] ?>" class="btn">
                                    Voir Détail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
