<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/espaceMembre.css">

<div class="container">
    <h1>Modifier le livre</h1>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <section class="admin-section">
        <form method="POST" action="index.php?action=modifierLivre&id=<?= $livre['id'] ?>" enctype="multipart/form-data" class="form-grid">

            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required>
            </div>

            <div class="form-group">
                <label>Auteur *</label>
                <input type="text" name="auteur" value="<?= htmlspecialchars($livre['auteur']) ?>" required>
            </div>

            <div class="form-group">
                <label>Date de sortie *</label>
                <input type="date" name="date_sortie" value="<?= htmlspecialchars($livre['date_sortie']) ?>" required>
            </div>

            <div class="form-group">
                <label>Genre / Cotation</label>
                <select name="cotation">
                    <option value="">— Sans genre —</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= htmlspecialchars($g['id_cotation']) ?>"
                            <?= ($livre['cotation'] ?? '') === $g['id_cotation'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['nom']) ?> (<?= htmlspecialchars($g['id_cotation']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group form-group-full">
                <label>Résumé</label>
                <textarea name="resume" rows="4"><?= htmlspecialchars($livre['resume'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Changer la couverture</label>
                <input type="file" name="image" accept="image/*">
                <small style="color:#7a6a58;">Laisser vide pour conserver la couverture actuelle.</small>
            </div>

            <?php if (!empty($livre['image'])): ?>
            <div class="form-group">
                <label>Couverture actuelle</label>
                <img src="<?= htmlspecialchars($livre['image']) ?>"
                     alt="Couverture actuelle"
                     style="max-width:120px; max-height:160px; border-radius:6px; border:1px solid #c8b89a;">
            </div>
            <?php endif; ?>

            <div class="form-group form-group-full" style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                <a href="index.php?action=detail-livre&id=<?= $livre['id'] ?>" class="btn-secondary">Annuler</a>
                <a href="index.php?action=membre&tab=livres" class="btn-secondary">Retour admin</a>
            </div>
        </form>
    </section>
</div>
