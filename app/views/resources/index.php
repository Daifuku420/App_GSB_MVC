<div class="container">
    <h1>Ressources (Produits et Praticiens)</h1>

    <h2>Liste des Praticiens</h2>
    <div class="table-container form-section">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Ville</th>
                    <th>Coefficient Confiance</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($praticiens)): ?>
                    <tr><td colspan="3">Aucun praticien trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($praticiens as $praticien): ?>
                        <tr>
                            <td><?= htmlspecialchars($praticien['pra_nom']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_ville']) ?></td>
                            <td><?= htmlspecialchars($praticien['pra_coefconfiance']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h2>Liste des Produits GSB</h2>
    <div class="table-container form-section">
        <table>
            <thead>
                <tr>
                    <th>Nom du Produit</th>
                    <th>Composition</th>
                    <th>Documentation</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($medicaments)): ?>
                    <tr><td colspan="3">Aucun médicament trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($medicaments as $medicament): ?>
                        <tr>
                            <td><?= htmlspecialchars($medicament['med_nomcommercial']) ?></td>
                            <td><?= htmlspecialchars($medicament['med_composition']) ?></td>
                            <td>
                                <?php
                                $depotLegal = trim($medicament['med_depotlegal']);
                                $pdfFile    = ROOT_PATH . '/assets/pdf/' . $depotLegal . '.pdf';
                                if (file_exists($pdfFile)):
                                ?>
                                    <a href="<?= BASE_URL ?>/assets/pdf/<?= htmlspecialchars($depotLegal) ?>.pdf"
                                       target="_blank" class="btn btn-sm">
                                        <i class="fas fa-file-pdf"></i> Fiche PDF
                                    </a>
                                <?php else: ?>
                                    <span style="color: #999; font-style: italic;">Non disponible</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
