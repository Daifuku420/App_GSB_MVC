<div class="container">
    <h1>Générateur de Hash de Mot de Passe</h1>
    <p><a href="<?= BASE_URL ?>/admin">&larr; Retour au panneau d'administration</a></p>

    <div class="form-section">
        <form action="<?= BASE_URL ?>/admin/password-hash" method="POST">
            <div class="form-group">
                <label for="password">Mot de passe à hasher</label>
                <input type="text" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Générer le hash</button>
        </form>

        <?php if (isset($hash) && $hash): ?>
            <div style="margin-top: 20px;">
                <h3>Hash généré :</h3>
                <textarea rows="3" style="width: 100%; font-family: monospace;"
                          onclick="this.select()"><?= htmlspecialchars($hash) ?></textarea>
            </div>
        <?php endif; ?>
    </div>
</div>
