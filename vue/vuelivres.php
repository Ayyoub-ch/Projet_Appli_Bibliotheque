<link rel="stylesheet" type="text/css" href="css/livre.css">

<!-- Formulaire de tri -->
<form method="post" action="index.php?action=livres">
    <label for="tri">Trier par :</label>
    <select name="tri" id="tri" onchange="this.form.submit()">
        <option value="cotation" <?= ($_POST['tri'] ?? '') === 'cotation' ? 'selected' : '' ?>>Cotation</option>
        <option value="titre" <?= ($_POST['tri'] ?? '') === 'titre' ? 'selected' : '' ?>>Titre</option>
        <option value="auteur" <?= ($_POST['tri'] ?? '') === 'auteur' ? 'selected' : '' ?>>Auteur</option>
    </select>
</form>
<h1>Voici l'ensemble des livres que l'on possède</h1>

<div class="livre-container">
    <?php
    if (isset($_POST['tri']) && in_array($_POST['tri'], ['cotation', 'titre', 'auteur'])) {
        usort($livres, function ($a, $b) {
            return strcmp($a[$_POST['tri']], $b[$_POST['tri']]);
        });
    }

    // Afficher les livres
    foreach ($livres as $livre) {
        echo "<div class='livre'>";
        
        // Afficher la couverture du livre
        if (!empty($livre['image'])) {
            echo "<div class='livre-cover'>";
            echo "<img src='data:image/jpeg;base64," . base64_encode($livre['image']) . "' alt='Couverture de " . htmlspecialchars($livre['titre']) . "' class='cover-image'>";
            echo "</div>";
        } else {
            echo "<div class='livre-cover no-cover'>";
            echo "<span class='no-cover-text'>Pas de couverture</span>";
            echo "</div>";
        }
        
        echo "<div class='livre-content'>";
        echo "<a href='index.php?action=detail-livre&id=" . urlencode($livre['id']) . "' class='livre-title'>";
        echo '<strong>Titre :</strong> ' . htmlspecialchars($livre['titre']) . '</a><br>';
        echo '<strong>Cotation :</strong> ' . htmlspecialchars($livre['cotation']) . '<br>';
        echo '<strong>Auteur :</strong> ' . htmlspecialchars($livre['auteur']) . '<br>';
        echo '<strong>Résumé :</strong> ' . htmlspecialchars($livre['resume']) . '<br>';
        echo "</div>";
        echo '</div>';
    }
    ?>
</div>


