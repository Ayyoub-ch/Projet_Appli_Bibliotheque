<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/espaceMembre.css">

<div class="container">
    <h1>Interface Administration</h1>
    <p class="welcome">Bienvenue, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <!-- Navigation des onglets -->
    <div class="admin-tabs">
        <a href="index.php?action=membre&tab=livres" class="tab-btn <?= ($tab === 'livres') ? 'active' : '' ?>">
            Gestion des livres
        </a>
        <a href="index.php?action=membre&tab=users" class="tab-btn <?= ($tab === 'users') ? 'active' : '' ?>">
            Gestion des utilisateurs
        </a>
        <a href="index.php?action=statistique" class="tab-btn">
            Statistiques
        </a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <!-- ═══════════════ ONGLET LIVRES ═══════════════ -->
    <?php if ($tab === 'livres'): ?>

    <section class="admin-section">
        <h2>Ajouter un livre</h2>
        <form method="POST" action="index.php?action=membre&tab=livres" enctype="multipart/form-data" class="form-grid">
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="titre" placeholder="Titre du livre" required>
            </div>
            <div class="form-group">
                <label>Auteur *</label>
                <input type="text" name="auteur" placeholder="Nom de l'auteur" required>
            </div>
            <div class="form-group">
                <label>Date de sortie *</label>
                <input type="date" name="date_sortie" required>
            </div>
            <div class="form-group">
                <label>Genre / Cotation</label>
                <select name="cotation">
                    <option value="">— Sans genre —</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= htmlspecialchars($g['id_cotation']) ?>">
                            <?= htmlspecialchars($g['nom']) ?> (<?= htmlspecialchars($g['id_cotation']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group form-group-full">
                <label>Résumé</label>
                <textarea name="resume" placeholder="Résumé du livre" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Couverture (jpg, png, gif)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="form-group form-group-full">
                <button type="submit" name="ajouter_livre" class="btn-primary">Ajouter le livre</button>
            </div>
        </form>
    </section>

    <section class="admin-section">
        <h2>Liste des livres</h2>
        <form method="GET" action="index.php" class="form-search">
            <input type="hidden" name="action" value="membre">
            <input type="hidden" name="tab" value="livres">
            <input type="text" name="recherche" placeholder="Filtrer par titre ou auteur..." value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
            <button type="submit" class="btn-secondary">Filtrer</button>
            <?php if (!empty($_GET['recherche'])): ?>
                <a href="index.php?action=membre&tab=livres" class="btn-secondary">Effacer</a>
            <?php endif; ?>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Date sortie</th>
                        <th>Cotation</th>
                        <th>Résumé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><?= htmlspecialchars($livre['id']) ?></td>
                        <td><a href="index.php?action=detail-livre&id=<?= $livre['id'] ?>"><?= htmlspecialchars($livre['titre']) ?></a></td>
                        <td><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td><?= htmlspecialchars($livre['date_sortie']) ?></td>
                        <td><?= htmlspecialchars($livre['cotation'] ?? '') ?></td>
                        <td class="resume-cell"><?= htmlspecialchars(mb_substr($livre['resume'] ?? '', 0, 60)) ?>…</td>
                        <td class="actions-cell">
                            <a href="index.php?action=modifierLivre&id=<?= $livre['id'] ?>" class="btn-edit">Modifier</a>
                            <form method="POST" action="index.php?action=membre&tab=livres" onsubmit="return confirm('Supprimer ce livre définitivement ?');" style="display:inline;">
                                <input type="hidden" name="id_livre" value="<?= $livre['id'] ?>">
                                <button type="submit" name="supprimer_livre" class="btn-delete">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($livres)): ?>
                    <tr><td colspan="7" style="text-align:center;">Aucun livre trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ═══════════════ ONGLET UTILISATEURS ═══════════════ -->
    <?php elseif ($tab === 'users'): ?>

    <section class="admin-section">
        <h2>Ajouter un utilisateur</h2>
        <form method="POST" action="index.php?action=membre&tab=users" class="form-grid">
            <div class="form-group">
                <label>Nom d'utilisateur *</label>
                <input type="text" name="new_username" placeholder="Nom d'utilisateur" required>
            </div>
            <div class="form-group">
                <label>Mot de passe * (min 6 car.)</label>
                <input type="password" name="new_password" placeholder="Mot de passe" required>
            </div>
            <div class="form-group">
                <label>Rôle</label>
                <select name="new_group">
                    <option value="patient">Utilisateur (patient)</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            <div class="form-group form-group-full">
                <button type="submit" name="ajouter_user" class="btn-primary">Créer l'utilisateur</button>
            </div>
        </form>
    </section>

    <section class="admin-section">
        <h2>Liste des utilisateurs</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom d'utilisateur</th>
                        <th>Rôle actuel</th>
                        <th>Changer le rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td>
                            <span class="badge badge-<?= $user['group'] === 'admin' ? 'admin' : 'user' ?>">
                                <?= $user['group'] === 'admin' ? 'Admin' : 'Utilisateur' ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="index.php?action=membre&tab=users" style="display:inline-flex; gap:5px;">
                                <input type="hidden" name="id_user" value="<?= $user['id'] ?>">
                                <select name="role">
                                    <option value="patient" <?= $user['group'] === 'patient' ? 'selected' : '' ?>>Utilisateur</option>
                                    <option value="admin" <?= $user['group'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" name="changer_role" class="btn-secondary">OK</button>
                            </form>
                        </td>
                        <td class="actions-cell">
                            <a href="index.php?action=adminUsers&id=<?= $user['id'] ?>" class="btn-edit">Modifier</a>
                            <?php if ($user['username'] !== $_SESSION['username']): ?>
                            <form method="POST" action="index.php?action=membre&tab=users" onsubmit="return confirm('Supprimer cet utilisateur ?');" style="display:inline;">
                                <input type="hidden" name="id_user" value="<?= $user['id'] ?>">
                                <button type="submit" name="supprimer_user" class="btn-delete">Supprimer</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                    <tr><td colspan="5" style="text-align:center;">Aucun utilisateur.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php endif; ?>
</div>
