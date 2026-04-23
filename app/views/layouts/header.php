<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'GSB Appli-CR' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
<header>
    <div class="header-content">
        <a href="<?= BASE_URL ?>/" class="logo" style="text-decoration: none;">GSB Appli-CR</a>
        <nav>
            <?php if (isset($user_role) && $user_role !== 'responsable de secteur'): ?>
                <a href="<?= BASE_URL ?>/dashboard"
                   class="<?= ($active_page ?? '') === 'dashboard' ? 'active' : '' ?>">Synthèse</a>
                <a href="<?= BASE_URL ?>/reports/create"
                   class="<?= ($active_page ?? '') === 'create_report' ? 'active' : '' ?>">Saisir un CR</a>
                <a href="<?= BASE_URL ?>/reports"
                   class="<?= ($active_page ?? '') === 'reports' ? 'active' : '' ?>">Consulter mes CR</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/resources"
               class="<?= ($active_page ?? '') === 'resources' ? 'active' : '' ?>">Ressources</a>
            <?php if (isset($is_admin) && $is_admin): ?>
                <a href="<?= BASE_URL ?>/admin"
                   class="<?= ($active_page ?? '') === 'admin' ? 'active' : '' ?>">Panneau Admin</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/account"
               class="<?= ($active_page ?? '') === 'account' ? 'active' : '' ?>">Mon Compte</a>
            <a href="<?= BASE_URL ?>/logout" class="btn btn-primary">Déconnexion</a>
        </nav>
    </div>
</header>
