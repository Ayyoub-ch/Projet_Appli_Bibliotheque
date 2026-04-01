<link rel="stylesheet" href="css/empruntLivre.css">

<div class="emprunt-wrapper">
    <div class="emprunt-card">
        <h1>Emprunter un livre</h1>

        <div class="emprunt-book-info">
            <p><strong>Titre :</strong> <?= htmlspecialchars($livre['titre']) ?></p>
            <p><strong>Auteur :</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
        </div>

        <form method="POST" class="emprunt-form">
            <div class="form-field">
                <label for="date_emprunt">Date d'emprunt</label>
                <input type="date" id="date_emprunt" name="date_emprunt"
                       value="<?= isset($date_emprunt) ? htmlspecialchars($date_emprunt) : '' ?>" required>
            </div>

            <div class="form-field">
                <label for="nb_jours">Nombre de jours</label>
                <input type="number" id="nb_jours" name="nb_jours" min="1"
                       value="<?= isset($nb_jours) ? htmlspecialchars($nb_jours) : '' ?>" required>
            </div>

            <button type="submit">Valider l'emprunt</button>
        </form>

        <a href="index.php?action=detail-livre&id=<?= $livre['id'] ?>" class="emprunt-back">← Retour au détail</a>
    </div>
</div>
