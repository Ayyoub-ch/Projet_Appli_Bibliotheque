
    <link rel="stylesheet" type="text/css" href="css/detailLivre.css">

    <div class="container">
        <h1><?= htmlspecialchars($livre['titre']) ?></h1>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
        <p><strong>Année :</strong> <?= htmlspecialchars($livre['date_sortie']) ?></p>
        <p><strong>Description :</strong></p>
        <p><?= nl2br(htmlspecialchars($livre['resume'])) ?></p>

        <?php if (!empty($livre['image'])): ?>
            <h3>Couverture :</h3>
            <img src="data:image/jpeg;base64,<?= base64_encode($livre['image']) ?>" alt="Couverture du livre">
        <?php endif; ?>
        
        <a href="index.php?action=modifierLivre&id=<?= $livre['id'] ?>" class="btn">Modifier ce livre</a>
        <a href="index.php?action=scanner&id=<?= $livre['id'] ?>" class="btn">Voir les scans</a>
        <a href="index.php?action=livres" class="btn">Retour à la liste</a>
    </div>
