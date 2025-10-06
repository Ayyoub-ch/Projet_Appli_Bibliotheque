<div class="container" style="position: relative;">
    <div class="logout-button" style="position: absolute; top: 20px; right: 20px;">
        <a href="index.php?action=logout"
           style="background-color: #e74c3c; color: #fff; padding: 8px 12px;
           border-radius: 5px; text-decoration: none; font-weight: bold;">
            Déconnexion
        </a>
    </div>

    <h1>Interface Administration</h1>
    <p>Bienvenue, <?= htmlspecialchars($_SESSION["username"]) ?> !</p>

  
    <div class="admin-actions" style="display: flex; justify-content: center; margin-bottom: 20px;">
        <a href="index.php?action=modifierUser" 
           style="background-color: var(--button-bg); color: var(--surface); padding: 10px 15px;
           border-radius: 5px; text-decoration: none; font-weight: bold; margin: 0 10px;">
            Gérer les utilisateurs
        </a>
    </div>

    <h2>Ajouter un livre</h2>
    <form method="POST" action="index.php?action=membre">
        <input type="text" name="titre" placeholder="Titre" required>
        <input type="text" name="auteur" placeholder="Auteur" required>
        <input type="date" name="date_sortie" required>
        <input type="text" name="resume" placeholder="Résumé" required>
        <button type="submit" name="ajouter" title="Ajouter le livre">Ajouter</button>
    </form>

    <h2>Rechercher un livre</h2>
    <form method="POST" action="index.php?action=membre">
        <input type="text" name="titre" placeholder="Titre" >
        <input type="text" name="auteur" placeholder="Auteur">

        <select name="statut" id="statut" required>
            <option value="">-- Etat du Livre --</option>
            <option value="rendu">Rendus</option>
            <option value="non_rendu">Non rendus</option>
        </select>

        <button type="submit" name="rechercher" title="Rechercher le livre">
            Rechercher
        </button>

    </form>

    <h2>Liste des livres (Gestion des stocks)</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Date de sortie</th>
                    <th>Résumé</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre):  ?>
                    <tr>
                        <td><?= htmlspecialchars($livre["id"]) ?></td>
                        <td><?= htmlspecialchars($livre["titre"]) ?></td>
                        <td><?= htmlspecialchars($livre["auteur"]) ?></td>
                        <td><?= htmlspecialchars($livre["date_sortie"]) ?></td>
                        <td><?= htmlspecialchars($livre["resume"]) ?></td>
                        <td>
                            <form method="POST" action="index.php?action=membre" onsubmit="return confirm(\'Supprimer définitivement ?\');">
                                <input type="hidden" name="supprimer" value="<?= htmlspecialchars($livre["id"]) ?>">
                                <button type="submit" title="Supprimer le livre" style="background: none; border: none; cursor: pointer;">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- retour de livre - connecté en bibliothécaire -->
    <h2 style="margin-top: 30px;">Retour de livre (Emprunts en cours)</h2>

    <!-- formulaire de recherche pour les emprunts -->
    <form method="GET" action="index.php">
        <input type="hidden" name="action" value="adminRetourLivre"> 
        <label for="search_emprunt"><b>Rechercher un emprunt par ID du livre :</b></label>  

        <input type="text" id="search_emprunt" name="search_emprunt" placeholder="ID du livre" value="<?= htmlspecialchars($_GET["search_emprunt"] ?? '') ?>" required>
        <button type="submit">Rechercher Emprunt</button>
    </form>

    <?php if (!empty($emprunts_en_cours)):  ?>
        <h3>Emprunt(s) en cours trouvé(s) :</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Emprunt</th>
                        <th>ID Livre</th>
                        <th>Titre du Livre</th>
                        <th>Date d'emprunt</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emprunts_en_cours as $emprunt): ?>
                        <tr>
                            <td><?= htmlspecialchars($emprunt["id_emprunt"]) ?></td>
                            <td><?= htmlspecialchars($emprunt["id_livre"]) ?></td>
                            <td><?= htmlspecialchars($emprunt["titre"]) ?></td>
                            <td><?= htmlspecialchars($emprunt["date_emprunt"]) ?></td>
                            <td>
                                <form action="index.php?action=traiterRetourLivre" method="post" onsubmit="return confirm(\'Confirmer le retour de ce livre ?\');">
                                    <input type="hidden" name="id_emprunt" value="<?= htmlspecialchars($emprunt["id_emprunt"]) ?>">
                                    <button type="submit" style="background-color: #28a745; color: white; padding: 5px 10px; border: none; border-radius: 3px;">Marquer comme Rendu</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php 
    // Afficher ce message seulement si une recherche a été effectuée et qu'aucun résultat n'a été trouvé
    elseif (isset($_GET["search_emprunt"]) && !empty($_GET["search_emprunt"])):
    ?>
        <p>Aucun emprunt en cours trouvé pour l'ID de livre <b><?= htmlspecialchars($_GET["search_emprunt"]) ?></b>.</p>
    <?php endif; ?>
</div>
