<link rel="stylesheet" href="css/modifierUser.css">
<div class="container">
    <h1>Gestion des utilisateurs</h1>
    
    <?php if (!empty($message)): ?>
        <div class="message success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <?php if (!empty($errorMessage)): ?>
        <div class="message error"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>
    
    <div class="user-selection">
        <h2>Sélectionner un utilisateur</h2>
        <form method="get" action="index.php">
            <input type="hidden" name="action" value="modifierUser">
            <select name="id" onchange="this.form.submit()">
                <option value="">-- Sélectionner un utilisateur --</option>
                <?php foreach ($allUsers as $user): ?>
                    <option value="<?= $user['id'] ?>" <?= ($userId == $user['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['username']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    
    <?php if ($userData): ?>
        <div class="user-form">
            <h2>Modifier l'utilisateur</h2>
            <form method="post" action="index.php?action=modifierUser&id=<?= $userData['id'] ?>">
                <input type="hidden" name="user_id" value="<?= $userData['id'] ?>">
                <input type="hidden" name="original_username" value="<?= htmlspecialchars($userData['username']) ?>">
                
                <div class="form-group">
                    <label for="username">Nom d'utilisateur:</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($userData['username']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Nouveau mot de passe:</label>
                    <input type="password" id="password" name="password">
                    <small>Laissez vide pour conserver le mot de passe actuel</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmer le mot de passe:</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="update_user" class="btn-primary">Mettre à jour</button>
                    <a href="index.php?action=membre" class="btn-secondary">Retour</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>
