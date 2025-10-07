<link rel="stylesheet" type="text/css" href="css/detailLivre.css">

<div class="container">
    <div class="book-header">
        <h1><?= htmlspecialchars($livre['titre']) ?></h1>
    </div>
    
    <div class="book-content">
        <?php if (!empty($livre['image'])): ?>
        <div class="book-image">
            <h3>Couverture</h3>
            <img src="data:image/jpeg;base64,<?= base64_encode($livre['image']) ?>" alt="Couverture du livre">
        </div>
        <?php endif; ?>
        
        <div class="book-details">
            <div class="detail-item">
                <strong>Auteur</strong>
                <?= htmlspecialchars($livre['auteur']) ?>
            </div>
            
            <div class="detail-item">
                <strong>Année de publication</strong>
                <?= htmlspecialchars($livre['date_sortie']) ?>
            </div>
            
            <div class="detail-item">
                <strong>Description</strong>
                <div class="description">
                    <?= nl2br(htmlspecialchars($livre['resume'])) ?>
                </div>
            </div>
        </div>
        
        <div class="book-actions">
            <a href="index.php?action=modifierLivre&id=<?= $livre['id'] ?>" class="btn">Modifier ce livre</a>
            <a href="index.php?action=scanner&id=<?= $livre['id'] ?>" class="btn">Voir les scans</a>
            <a href="index.php?action=livres" class="btn">Retour à la liste</a>
        </div>
    </div>
</div>
