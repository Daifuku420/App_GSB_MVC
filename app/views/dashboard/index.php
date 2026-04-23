<div class="container">
    <h1>Tableau de Bord – <?= trim(htmlspecialchars($user_prenom) . ' ' . htmlspecialchars($user_nom)) ?></h1>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars((string) $cr_ce_mois) ?></div>
            <div class="stat-label">Comptes-Rendus ce mois</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars((string) $visites_cette_annee) ?></div>
            <div class="stat-label">Visites cette année</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars((string) $confiance_moyenne) ?></div>
            <div class="stat-label">Coef. Confiance moyen (visites)</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars($derniere_visite_texte) ?></div>
            <div class="stat-label">Dernière visite</div>
        </div>
    </div>

    <h2>Actions Rapides</h2>
    <p>
        <a href="<?= BASE_URL ?>/reports/create" class="btn btn-primary">
            Saisir un Nouveau Compte-Rendu
        </a>
        <a href="<?= BASE_URL ?>/reports" class="btn">Consulter l'historique</a>
    </p>

    <h2>Rappels et Alertes</h2>
    <div class="alert-list form-section">
        <?php if (empty($alertes)): ?>
            <p>Aucun rappel ou alerte pour le moment.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($alertes as $alerte): ?>
                    <li><i class="fas fa-exclamation-triangle"></i> <?= $alerte ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
