<div id="pageRecherche">
    <div class="col-gauche">
        <form name="recherche" method="POST" action="">
            <label for="leGenreChoisi">Choisir un genre</label>
            <select name="leGenreChoisi" id="leGenreChoisi">
            <option value="">-- Sélectionnez un genre --</option>
            <?php
            foreach ($lesGenres as $unGenre) {
                $selected = (isset($_POST['leGenreChoisi']) && $_POST['leGenreChoisi'] == $unGenre['id']) ? 'selected' : ''; // pour que le genre selectionné soit celui affiché après validation du form
                echo '<option value="' . htmlspecialchars($unGenre['id']) . '" ' . $selected . '>' . htmlspecialchars($unGenre['libelle']) . '</option>';
            }
            ?>
        </select>

        <br>

            <label for="leTitreChoisi">Chercher un titre</label>
            <input type="text" name="leTitreChoisi" value="<?php echo htmlspecialchars($_POST['leTitreChoisi'] ?? ''); ?>" >
            <br>
            <label for="lAuteurChoisi">Chercher un auteur</label>
            <input type="text" name="lAuteurChoisi" value="<?php echo htmlspecialchars($_POST['lAuteurChoisi'] ?? ''); ?>" >
            <br>

            <label for="lAnneeChoisie">Chercher une année</label>
            <input type="text" name="lAnneeChoisie" value="<?php echo htmlspecialchars($_POST['lAnneeChoisie'] ?? ''); ?>" >
            <br>

            <label for="laCoteChoisie">Chercher une cote</label>
            <input type="text" name="laCoteChoisie" value="<?php echo htmlspecialchars($_POST['laCoteChoisie'] ?? ''); ?>" >
            <br>

            <label for="lIsbnChoisi">Chercher un ISBN</label>
            <input type="text" name="lIsbnChoisi" value="<?php echo htmlspecialchars($_POST['lIsbnChoisi'] ?? ''); ?>" >

            <br>
            <br>


            <input type="submit" class="button-8" value="Recherche" name="recherche" >
            </form>

            
    </div>
    <div class='col-milieu'>
    <form method="POST" action="">
    <label for="tri">Trier par:</label>
    <select name="tri" id="tri">
        <option value="">-- Critères --</option>
        <option value="titre" <?php echo (isset($_POST['tri']) && $_POST['tri'] == 'titre') ? 'selected' : ''; ?>>Titre</option>
        <option value="auteur" <?php echo (isset($_POST['tri']) && $_POST['tri'] == 'auteur') ? 'selected' : ''; ?>>Auteur</option>
        <option value="ISBN" <?php echo (isset($_POST['tri']) && $_POST['tri'] == 'ISBN') ? 'selected' : ''; ?>>ISBN</option>
    </select>
    <button type="submit" name="trier" class="button-8">Trier</button>
</form>


    <?php

    $lesLivres = $_SESSION['lesLivres'] ?? []; 

if(isset($_POST['voirLivres']) || isset($_POST['trier']) ||isset($_POST['recherche'])){
    if (!empty($lesLivres)) {
        echo "<div class='cards-container'>";
        foreach ($lesLivres as $livre) {
            echo "<div class='card'>"; 
            echo "<img src='" . htmlspecialchars($livre['couverture']) . "' alt='Couverture du livre' class='card-image'>"; 
            echo "<div class='card-content'>"; 
            echo "<h3>" . htmlspecialchars($livre['titre']) . "</h3>"; 
            echo "<p><strong>Auteur :</strong> " . htmlspecialchars($livre['auteur']) . "</p>"; 
            echo "<p><strong>Date de sortie :</strong> " . htmlspecialchars($livre['dateSortie']) . "</p>"; 
            echo "<p><strong>Cote :</strong> " . htmlspecialchars($livre['cote']) . "</p>"; 
            echo "<p><strong>ISBN :</strong> " . htmlspecialchars($livre['ISBN']) . "</p>"; 
            echo "<p><strong>Résumé :</strong> " . htmlspecialchars($livre['resume_court']) . "...</p>"; 
            echo '<form method="POST" action="" target="_blank">';
            echo '<input type="hidden" name="ISBNLivre" value="' . htmlspecialchars($livre['ISBN']) . '">';
            echo '<input class="button-24" type="submit" name="genererPDF" value="Générer le PDF">';
            echo '</form>';


            echo "</div>"; 
            echo "</div>"; 
        }
        echo "</div>"; 
    } 
}


    
?>

    
    

    </div>
    <div class="col-droite">
            <form method="POST" action="">
                <input class="button-24" type="submit" name="voirLivres" value="Voir tous les livres">
            </form>
        </div>
</div>
