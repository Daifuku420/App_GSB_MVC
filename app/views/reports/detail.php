<div class="container">
    <h1>Détail du Compte-Rendu N°<?= htmlspecialchars($rapport['rap_num']) ?></h1>
    <p><a href="<?= BASE_URL ?>/reports">&larr; Retour à la liste</a></p>

    <div class="form-section">
        <h3>Informations Générales</h3>
        <div class="user-details">
            <p><strong>Date de la visite :</strong>
                <?= htmlspecialchars(date('d/m/Y', strtotime($rapport['rap_date']))) ?>
            </p>
            <p><strong>Visiteur :</strong>
                <?= htmlspecialchars($rapport['vis_prenom'] . ' ' . $rapport['vis_nom']) ?>
            </p>
            <p><strong>Praticien :</strong>
                <?= htmlspecialchars($rapport['pra_prenom'] . ' ' . $rapport['pra_nom'] . ' (' . $rapport['pra_ville'] . ')') ?>
            </p>
            <p><strong>Motif :</strong>
                <?= htmlspecialchars(ucfirst($rapport['rap_motif'])) ?>
            </p>
        </div>
    </div>

    <div class="form-section">
        <h3>Bilan de la Visite</h3>
        <p style="white-space: pre-wrap; background-color: #f8f9fa; padding: 15px; border-radius: 4px; border: 1px solid #dee2e6;">
            <?= htmlspecialchars($rapport['rap_bilan']) ?>
        </p>
    </div>

    <div class="form-section">
        <h3>Échantillons Offerts</h3>
        <?php if (empty($echantillons)): ?>
            <p>Aucun échantillon n'a été distribué lors de cette visite.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($echantillons as $echantillon): ?>
                    <li>
                        <?= htmlspecialchars($echantillon['med_nomcommercial']) ?>
                        (Quantité : <?= htmlspecialchars($echantillon['off_qte']) ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
