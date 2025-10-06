<div class="container" 
     style="max-width: 500px; margin: 50px auto; background: #3b3b3b; padding: 20px 30px;
            border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3); font-family: Arial, sans-serif; color: #f5f5f5;">
    
    <h1 style="text-align: center; margin-bottom: 20px; font-size: 1.8rem; color: #ffd369;">
        Emprunter le livre
    </h1>

    <form method="POST">
        <p><strong>Titre :</strong> <?= htmlspecialchars($livre['titre']) ?></p>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>

        <label for="date_emprunt" style="display:block; margin-top:15px; font-weight:bold; color:#ffd369;">
            Date d'emprunt :
        </label>
        <input type="date" id="date_emprunt" name="date_emprunt"
               value="<?= isset($date_emprunt) ? htmlspecialchars($date_emprunt) : '' ?>" required
               style="width:100%; padding:10px; margin-top:5px; border:none; border-radius:8px;
                      background:#fff; color:#333; font-size:1rem; box-sizing:border-box;">

        <label for="nb_jours" style="display:block; margin-top:15px; font-weight:bold; color:#ffd369;">
            Nombre de jours :
        </label>
        <input type="number" id="nb_jours" name="nb_jours" min="1"
               value="<?= isset($nb_jours) ? htmlspecialchars($nb_jours) : '' ?>" required
               style="width:100%; padding:10px; margin-top:5px; border:none; border-radius:8px;
                      background:#fff; color:#333; font-size:1rem; box-sizing:border-box;">

        <button type="submit"
                style="margin-top:20px; width:100%; padding:12px; font-size:1rem; font-weight:bold;
                       background-color:#ffd369; border:none; border-radius:8px; color:#333; cursor:pointer;">
            Valider l'emprunt
        </button>
    </form>

    <a href="index.php?action=detail-livre&id=<?= $livre['id'] ?>"
       style="display:inline-block; margin-top:15px; color:#ffd369; text-decoration:none; font-size:0.95rem;">
       Retour au détail
    </a>
</div>
