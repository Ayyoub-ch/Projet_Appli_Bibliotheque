<div class="container" style="position: relative;">
    <div class="logout-button" style="position: absolute; top: 20px; right: 20px;">
        <a href="index.php?action=export_data"
           style="background-color: #27B4F5; color: #fff; padding: 8px 12px;
           border-radius: 5px; text-decoration: none; font-weight: bold;">
            Télécharger les données
        </a>
        <a href="index.php?action=supprUser"
           style="background-color: #e74c3c; color: #fff; padding: 8px 12px;
           border-radius: 5px; text-decoration: none; font-weight: bold;">
            Supprimer les données
        </a>
    </div>

    <h1>Interface Patient</h1>
    <p>Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?> !</p>


    <h2>Rechercher un livre</h2>
    <form method="POST" action="index.php?action=patient">
        <input type="text" name="titre" placeholder="Titre" >
        <input type="text" name="auteur" placeholder="Auteur">

        <button type="submit" name="rechercher" title="Rechercher le livre">
            Rechercher
        </button>
    </form>

    <h2>Liste des livres</h2>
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
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><?= htmlspecialchars($livre['id']) ?></td>
                        <td><?= htmlspecialchars($livre['titre']) ?></td>
                        <td><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td><?= htmlspecialchars($livre['date_sortie']) ?></td>
                        <td><?= htmlspecialchars($livre['resume']) ?></td>
                        <td>
                        <form method="GET" action="index.php">
                            <input type="hidden" name="action" value="emprunter">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($livre['id']) ?>">
                            <button type="submit" title="Emprunter ce livre" style="background-color: #2ecc71; color: #fff; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                                Emprunter
                            </button>
                        </form>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>