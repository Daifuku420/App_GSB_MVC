<div class="container">
    <h1>Créer un Nouvel Utilisateur</h1>
    <p><a href="<?= BASE_URL ?>/admin">&larr; Retour au panneau d'administration</a></p>

    <?php if ($message): ?>
        <div class="alert-<?= $message_type === 'success' ? 'success' : 'error' ?>"
             style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/users/store" method="POST" class="form-section">
        <div class="form-group">
            <label for="matricule">Matricule</label>
            <input type="text" id="matricule" name="matricule" required>
        </div>
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" required>
        </div>
        <div class="form-group">
            <label for="cp">Code Postal</label>
            <input type="text" id="cp" name="cp" required>
        </div>
        <div class="form-group">
            <label for="ville">Ville</label>
            <input type="text" id="ville" name="ville" required>
        </div>
        <div class="form-group">
            <label for="date_embauche">Date d'embauche</label>
            <input type="date" id="date_embauche" name="date_embauche"
                   value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
            <label for="reg_code">Région</label>
            <select id="reg_code" name="reg_code" required>
                <option value="">-- Sélectionner une région --</option>
                <?php foreach ($regions as $region): ?>
                    <option value="<?= htmlspecialchars($region['reg_code']) ?>">
                        <?= htmlspecialchars($region['reg_nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="role">Rôle</label>
            <select id="role" name="role" required>
                <option value="visiteur">Visiteur</option>
                <option value="délégué régional">Délégué Régional</option>
                <option value="responsable de secteur">Responsable de Secteur</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Créer l'utilisateur</button>
    </form>
</div>
