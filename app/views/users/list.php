<div class="container">
    <h1>Gestion des Utilisateurs</h1>
    <p><a href="<?= BASE_URL ?>/admin">&larr; Retour au panneau d'administration</a></p>

    <?php if ($message): ?>
        <div class="alert-<?= $message_type === 'success' ? 'success' : 'error' ?>"
             style="padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div style="margin-bottom: 20px;">
        <a href="<?= BASE_URL ?>/users/create" class="btn btn-primary">
            + Créer un nouvel utilisateur
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Rôle</th>
                    <th>Région</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $utilisateur): ?>
                    <tr>
                        <td><?= htmlspecialchars($utilisateur['vis_matricule']) ?></td>
                        <td><?= htmlspecialchars($utilisateur['vis_nom']) ?></td>
                        <td><?= htmlspecialchars($utilisateur['vis_prenom']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($utilisateur['vis_role'])) ?></td>
                        <td><?= htmlspecialchars($utilisateur['reg_nom'] ?? 'N/A') ?></td>
                        <td style="display: flex; gap: 10px;">
                            <a href="<?= BASE_URL ?>/users/<?= urlencode($utilisateur['vis_matricule']) ?>/edit"
                               class="btn">Modifier</a>
                            <form action="<?= BASE_URL ?>/users/<?= urlencode($utilisateur['vis_matricule']) ?>/delete"
                                  method="POST"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">
                                <button type="submit" class="btn"
                                        style="background-color: #dc3545; color: white;">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
