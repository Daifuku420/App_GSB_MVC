<div class="container">
    <h1>Modifier l'Utilisateur :
        <?= htmlspecialchars($user_to_edit['vis_prenom'] . ' ' . $user_to_edit['vis_nom']) ?>
    </h1>
    <p><a href="<?= BASE_URL ?>/users">&larr; Retour à la liste des utilisateurs</a></p>

    <?php if ($message): ?>
        <div class="alert-<?= $message_type === 'success' ? 'success' : 'error' ?>"
             style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/users/<?= urlencode($user_to_edit['vis_matricule']) ?>/update"
          method="POST" class="form-section">
        <div class="form-group">
            <label>Matricule</label>
            <input type="text" value="<?= htmlspecialchars($user_to_edit['vis_matricule']) ?>" disabled>
        </div>
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom"
                   value="<?= htmlspecialchars($user_to_edit['vis_nom']) ?>" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom"
                   value="<?= htmlspecialchars($user_to_edit['vis_prenom']) ?>" required>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse"
                   value="<?= htmlspecialchars($user_to_edit['vis_adresse']) ?>" required>
        </div>
        <div class="form-group">
            <label for="cp">Code Postal</label>
            <input type="text" id="cp" name="cp"
                   value="<?= htmlspecialchars($user_to_edit['vis_cp']) ?>" required>
        </div>
        <div class="form-group">
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville"
                   value="<?= htmlspecialchars($user_to_edit['vis_ville']) ?>" required>
        </div>
        <div class="form-group">
            <label for="date_embauche">Date d'embauche</label>
            <input type="date" id="date_embauche" name="date_embauche"
                   value="<?= htmlspecialchars($user_to_edit['vis_dateembauche']) ?>" required>
        </div>
        <div class="form-group">
            <label for="reg_code">Région</label>
            <select id="reg_code" name="reg_code" required>
                <option value="">-- Sélectionner une région --</option>
                <?php foreach ($regions as $region): ?>
                    <option value="<?= htmlspecialchars($region['reg_code']) ?>"
                        <?= $user_to_edit['reg_code'] == $region['reg_code'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($region['reg_nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="role">Rôle</label>
            <select id="role" name="role" required>
                <option value="visiteur"
                    <?= $user_to_edit['vis_role'] === 'visiteur' ? 'selected' : '' ?>>Visiteur</option>
                <option value="délégué régional"
                    <?= $user_to_edit['vis_role'] === 'délégué régional' ? 'selected' : '' ?>>
                    Délégué Régional
                </option>
            </select>
        </div>

        <hr style="margin: 20px 0;">
        <h3>Changer le mot de passe (Optionnel)</h3>
        <div class="form-group">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password">
            <small>Laissez vide pour ne pas changer le mot de passe.</small>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>
