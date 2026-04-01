<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/espaceMembre.css">

<div class="container">
    <h1>Modifier un utilisateur</h1>

    <div class="admin-tabs">
        <a href="index.php?action=membre&tab=livres" class="tab-btn">Gestion des livres</a>
        <a href="index.php?action=membre&tab=users" class="tab-btn">Gestion des utilisateurs</a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <section class="admin-section">
        <h2>Sélectionner un utilisateur</h2>
        <form method="get" action="index.php" class="form-search">
            <input type="hidden" name="action" value="adminUsers">
            <select name="id" onchange="this.form.submit()">
                <option value="">-- Choisir un utilisateur --</option>
                <?php foreach ($allUsers as $user): ?>
                    <option value="<?= $user['id'] ?>" <?= ($userId == $user['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['username']) ?>
                        (<?= $user['group'] === 'admin' ? 'Admin' : 'Utilisateur' ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </section>

    <?php if ($userData): ?>
    <section class="admin-section">
        <h2>Modifier : <?= htmlspecialchars($userData['username']) ?></h2>
        <form method="post" action="index.php?action=adminUsers&id=<?= $userData['id'] ?>" class="form-grid">
            <input type="hidden" name="user_id" value="<?= $userData['id'] ?>">
            <input type="hidden" name="original_username" value="<?= htmlspecialchars($userData['username']) ?>">

            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" value="<?= htmlspecialchars($userData['username']) ?>" required>
            </div>

            <div class="form-group">
                <label>Nouveau mot de passe</label>
                <input type="password" name="password" placeholder="Laisser vide pour ne pas changer">
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" placeholder="Confirmer le nouveau mot de passe">
            </div>

            <div class="form-group form-group-full" style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" name="update_user" class="btn-primary">Mettre à jour</button>
                <a href="index.php?action=membre&tab=users" class="btn-secondary">Retour</a>
            </div>
        </form>
    </section>
    <?php endif; ?>
</div>
