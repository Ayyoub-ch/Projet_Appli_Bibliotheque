<form name="ajoutLivre" method="POST" action="" enctype="multipart/form-data">
    
    <label for="leISBN">Entrer le ISBN du livre </label>
    <input type="text" name="leISBN" >
    <br>
    <label for="leTitre">Entrer le Titre</label>
    <input type="text" name="leTitre" >
    <br>

    <label for="lAuteur">Entrer l'auteur</label>
    <input type="text" name="lAuteur" >
    <br>

    <label for="laDate">Entrer la date de sortie </label>
    <input type="date" name="laDate" >
    <br>

   


    <label for="leGenre">Choisissez un genre</label>
    <select name="leGenre" >
        <option value="">-- Sélectionnez un genre --</option>
        <?php
    
        foreach ($lesGenres as $unGenre) {
            echo '<option value="' . htmlspecialchars($unGenre['id']) . '">' . htmlspecialchars($unGenre['libelle']) . '</option>';
        }
        ?>
    </select>
    <br>

    <label for="leResume">Entrer le résumé</label>
    <textarea rows="5" cols="33" name="leResume" ></textarea>
    <br>

    
    <label for="laCouverture">Choisir la couverture</label>
    <input type="file" name="laCouverture">


    <br>

    <input type="submit" class="button-8" value="Ajouter le livre" name="ajoutLivre" >
   

   
</form>

<?php 

    if (isset($_POST['ajoutLivre'])) {
        if ($ajout) { // Si l'ajout a été fait, il retourne un booléen. S'il est vrai alors il affiche les détails du livre
            echo "Le livre suivant a été ajouté: ";
            echo "<p>ISBN: " . htmlspecialchars($ISBN) . "</p>";
            echo "<p>Titre: " . htmlspecialchars($titre) . "</p>";
            echo "<p>Auteur: " . htmlspecialchars($auteur) . "</p>";
            echo "<p>Date de sortie: " . htmlspecialchars($dateSortie) . "</p>";
            echo "<p>Résumé: " . htmlspecialchars($resumeLivre) . "</p>";
    
            
    
            if ($statement->rowCount() > 0) { // si ce livre existe, on affiche le genre et la cote
                while ($livre = $statement->fetch(PDO::FETCH_ASSOC)) {
                    echo "<p>Genre : " . htmlspecialchars($livre['libelle']) . "</p>";
                    echo "<p>Côte : " . htmlspecialchars($livre['cote']) . "</p>";
                }
            } 
        } 
        else {
            echo "Erreur. Le livre n'a pas été ajouté";
            
        }
    }

    
   
?>