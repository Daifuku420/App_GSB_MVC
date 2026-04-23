<div class="container">
    <h1><i class="fas fa-user-shield"></i> Panneau d'Administration</h1>
    <p>Bienvenue dans l'espace d'administration. Rôle : <strong><?= htmlspecialchars(ucfirst($user_role)) ?></strong></p>

    <?php if ($user_role === 'responsable de secteur'): ?>
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
            <div class="stat-card" style="text-align: left;">
                <h3><i class="fas fa-book-reader"></i> Rapports d'Activité</h3>
                <p>Consultez les comptes-rendus de tous les visiteurs et filtrez par région ou par visiteur.</p>
                <a href="<?= BASE_URL ?>/reports/admin" class="btn btn-primary">Consulter tous les CR</a>
            </div>
            <div class="stat-card" style="text-align: left;">
                <h3><i class="fas fa-users-cog"></i> Gestion des Utilisateurs</h3>
                <p>Créez, modifiez ou supprimez des comptes pour les visiteurs et administrateurs.</p>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <a href="<?= BASE_URL ?>/users" class="btn btn-primary">Gérer les utilisateurs</a>
                    <a href="<?= BASE_URL ?>/users/create" class="btn btn-primary">Créer un utilisateur</a>
                </div>
            </div>
            <div class="stat-card" style="text-align: left;">
                <h3><i class="fas fa-cogs"></i> Gestion des Ressources</h3>
                <p>Ajoutez, modifiez ou supprimez des praticiens et des médicaments.</p>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <a href="<?= BASE_URL ?>/practitioners" class="btn btn-primary">Gérer les praticiens</a>
                    <a href="<?= BASE_URL ?>/medicaments" class="btn btn-primary">Gérer les médicaments</a>
                </div>
            </div>
            <div class="stat-card" style="text-align: left;">
                <h3><i class="fas fa-pills"></i> Suivi des Échantillons</h3>
                <p>Consultez l'historique de tous les échantillons distribués par les visiteurs.</p>
                <a href="<?= BASE_URL ?>/admin/samples" class="btn btn-primary">Voir le suivi</a>
            </div>
        </div>

    <?php elseif ($user_role === 'délégué régional'): ?>
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
            <div class="stat-card" style="text-align: left;">
                <h3><i class="fas fa-book-reader"></i> Rapports d'Activité (Région)</h3>
                <p>Consultez les comptes-rendus de tous les visiteurs de votre région.</p>
                <a href="<?= BASE_URL ?>/reports/region" class="btn btn-primary">Consulter les CR de ma région</a>
            </div>
        </div>
    <?php endif; ?>

    <h2 style="margin-top: 40px;">Outils Techniques</h2>
    <p>
        Générez un hash de mot de passe sécurisé pour une insertion manuelle en base de données.
        <a href="<?= BASE_URL ?>/admin/password-hash">Accéder au générateur de hash</a>.
    </p>
</div>
