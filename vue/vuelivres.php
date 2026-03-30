<link rel="stylesheet" type="text/css" href="css/livre.css">

<div class="livres-header">
    <h1>Nos livres</h1>
    <form method="get" action="index.php" class="sort-form">
        <input type="hidden" name="action" value="livres">
        <label for="tri">Trier par :</label>
        <select name="tri" id="tri" onchange="this.form.submit()">
            <option value="cotation" <?= ($_GET['tri'] ?? '') === 'cotation' ? 'selected' : '' ?>>Cotation</option>
            <option value="titre"    <?= ($_GET['tri'] ?? '') === 'titre'    ? 'selected' : '' ?>>Titre</option>
            <option value="auteur"   <?= ($_GET['tri'] ?? '') === 'auteur'   ? 'selected' : '' ?>>Auteur</option>
        </select>
    </form>
</div>

<div class="livre-container">
    <?php foreach ($livres as $livre): ?>
    <a href="index.php?action=detail-livre&id=<?= urlencode($livre['id']) ?>" class="livre-card-link">
        <div class="livre">

            <?php if (!empty($livre['image'])): ?>
                <div class="livre-cover">
                    <img src="data:image/jpeg;base64,<?= base64_encode($livre['image']) ?>"
                         alt="Couverture de <?= htmlspecialchars($livre['titre']) ?>"
                         class="cover-image">
                </div>
            <?php else: ?>
                <div class="livre-cover no-cover">
                    <span class="no-cover-text">Pas de couverture</span>
                </div>
            <?php endif; ?>

            <div class="livre-content">
                <p class="livre-titre"><?= htmlspecialchars($livre['titre']) ?></p>
                <p class="livre-auteur"><?= htmlspecialchars($livre['auteur']) ?></p>
                <?php if (!empty($livre['cotation'])): ?>
                    <p class="livre-cotation"><?= htmlspecialchars($livre['cotation']) ?></p>
                <?php endif; ?>
                <?php if (!empty($livre['resume'])): ?>
                    <p class="livre-resume"><?= htmlspecialchars(mb_substr($livre['resume'], 0, 80)) ?>…</p>
                <?php endif; ?>
            </div>

            <span class="btn-voir">Voir le livre</span>
        </div>
    </a>
    <?php endforeach; ?>

    <?php if (empty($livres)): ?>
        <p style="text-align:center; width:100%; padding:40px;">Aucun livre disponible.</p>
    <?php endif; ?>
</div>
