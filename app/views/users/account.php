<div class="container">
    <h1>Mon Compte</h1>

    <?php if ($message): ?>
        <div class="alert-<?= $message_type === 'success' ? 'success' : 'error' ?>"
             style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/account" method="POST">
        <div class="form-section">
            <h3>Informations Personnelles</h3>
            <p><strong>Matricule :</strong> <?= htmlspecialchars($user_id) ?></p>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom"
                       value="<?= htmlspecialchars($user_details['vis_prenom'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom"
                       value="<?= htmlspecialchars($user_details['vis_nom'] ?? '') ?>" required>
            </div>

            <p><strong>Adresse :</strong> <?= htmlspecialchars($user_details['vis_adresse'] ?? '') ?></p>
            <p><strong>Code Postal :</strong> <?= htmlspecialchars($user_details['vis_cp'] ?? '') ?></p>
            <p><strong>Ville :</strong> <?= htmlspecialchars($user_details['vis_ville'] ?? '') ?></p>
            <p><strong>Date d'embauche :</strong>
                <?= htmlspecialchars(date('d/m/Y', strtotime($user_details['vis_dateembauche'] ?? 'now'))) ?>
            </p>
            <p><strong>Rôle :</strong> <?= htmlspecialchars(ucfirst($user_details['vis_role'] ?? '')) ?></p>

            <button type="submit" name="update_profile" class="btn btn-primary">
                Mettre à jour mes informations
            </button>
        </div>
    </form>

    <form action="<?= BASE_URL ?>/account" method="POST">
        <div class="form-section">
            <h3>Changer le mot de passe</h3>
            <div class="form-group">
                <label for="current_password">Mot de passe actuel</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">Nouveau mot de passe</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" name="update_password" class="btn btn-primary">
                Changer le mot de passe
            </button>
        </div>
    </form>
</div>
