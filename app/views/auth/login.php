<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSB Appli-CR - Connexion</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
</head>
<body>
    <div class="login-box">
        <h2>Connexion Appli-CR</h2>
        <p class="logo">GSB</p>

        <form action="<?= BASE_URL ?>/" method="POST">
            <?php if (isset($erreur) && $erreur): ?>
                <div class="alert-error" style="margin-bottom: 15px; padding: 10px; border-radius: 4px;">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="identifiant">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" required>
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Se Connecter</button>
            <a href="<?= BASE_URL ?>/forgot-password"
               style="display: block; margin-top: 15px; font-size: 14px; text-align: right;">
                Mot de passe oublié ?
            </a>
        </form>
    </div>
</body>
</html>
