<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSB - Mot de Passe Oublié</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
</head>
<body>
    <div class="login-box">
        <h2>Mot de Passe Oublié</h2>

        <?php if (isset($message) && $message): ?>
            <div class="alert-<?= htmlspecialchars($message_type ?? 'success') ?>"
                 style="margin-bottom: 15px; padding: 10px; border-radius: 4px; text-align: left;">
                <?= htmlspecialchars($message) ?>
            </div>
            <a href="<?= BASE_URL ?>/" class="btn btn-primary" style="width: 100%;">
                Retour à la connexion
            </a>
        <?php elseif ($show_form ?? true): ?>
            <p style="text-align: left; font-size: 14px; margin-bottom: 20px;">
                Veuillez saisir votre adresse e-mail professionnelle. Nous vous enverrons un lien pour réinitialiser votre mot de passe.
            </p>
            <form action="<?= BASE_URL ?>/forgot-password" method="POST">
                <div class="form-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                    Envoyer le lien
                </button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
