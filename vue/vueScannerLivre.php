<link rel="stylesheet" href="css/scannerLivre.css">

<div class="container">
    <h1>Scans de « <?= htmlspecialchars($livre['titre']) ?> »</h1>

    <?php if (empty($scans)): ?>
        <p style="text-align:center; color:var(--muted); padding:30px 0;">Aucun scan disponible pour ce livre.</p>
    <?php else: ?>
        <div class="book-list">
            <?php foreach ($scans as $scan): ?>
                <div class="book-card">
                    <img src="<?= htmlspecialchars($scan['chemin']) ?>"
                         alt="<?= htmlspecialchars($scan['description'] ?: $livre['titre']) ?>">
                    <?php if (!empty($scan['description'])): ?>
                        <p class="form-text"><?= htmlspecialchars($scan['description']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a href="index.php?action=detail-livre&id=<?= $id ?>" class="btn">← Retour au détail</a>
    <a href="index.php?action=livres" class="btn">← Liste des livres</a>
</div>
