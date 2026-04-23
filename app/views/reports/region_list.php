<?php
function create_excerpt(string $text, int $length = 100): string {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}
?>
<div class="container">
    <h1>
        Consultation des Comptes-Rendus par Région
        <?php if ($user_role === 'délégué régional' && !empty($rapports)): ?>
            (<?= htmlspecialchars($rapports[0]['reg_nom']) ?>)
        <?php endif; ?>
    </h1>

    <div class="form-section">
        <h3>Filtrer les résultats</h3>
        <form action="<?= BASE_URL ?>/reports/region" method="GET" class="filter-form">
            <?php if ($user_role === 'responsable de secteur'): ?>
                <div class="form-group">
                    <label for="reg_code">Région</label>
                    <select id="reg_code" name="reg_code" onchange="this.form.submit()">
                        <option value="">-- Sélectionner une région --</option>
                        <?php foreach ($regions_in_sector as $region): ?>
                            <option value="<?= htmlspecialchars($region['reg_code']) ?>"
                                <?= ($selected_region_code ?? '') == $region['reg_code'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($region['reg_nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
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
            <?php if ($user_role === 'responsable de secteur' && !empty($selected_region_code)): ?>
                <input type="hidden" name="reg_code" value="<?= htmlspecialchars($selected_region_code) ?>">
            <?php endif; ?>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </form>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rapports)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">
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
                            <td>
                                <a href="<?= BASE_URL ?>/reports/<?= htmlspecialchars($rapport['rap_num']) ?>" class="btn">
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
