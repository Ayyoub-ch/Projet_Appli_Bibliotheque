<h1>Detail livre</h1>
<div class="card-container">
<p class=card><?php
"<a href='./index.php?action=chercher'>" ?>
Retour à la liste des livres</p>
        <h1><?= $resultat['titre']; ?></h1>
        <p>Cote :<?= $resultat['cote']; ?></p>
        <p>auteur :<?= $resultat['auteur']; ?></p>
        <p>Date de Sotie :<?= $resultat['dateSortie']; ?> </p>
        <p>Resume :<?= $resultat['resume']; ?></p>
 </div>