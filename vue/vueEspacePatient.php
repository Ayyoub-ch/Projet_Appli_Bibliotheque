<link rel="stylesheet" href="css/patient.css">

<div class="container">
    <h1>Mon espace</h1>
    <p>Bienvenue, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> !</p>

    <div class="user-actions">
        <a href="index.php?action=export_data" class="btn-export">Télécharger mes données</a>
        <a href="index.php?action=supprUser" class="btn-danger"
           onclick="return confirm('Supprimer définitivement votre compte ?');">Supprimer mon compte</a>
    </div>

    <section class="patient-search">
        <h2>Rechercher un livre</h2>
        <form method="POST" action="index.php?action=patient" class="patient-search-form">
            <input type="text" name="titre" placeholder="Titre" value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>">
            <input type="text" name="auteur" placeholder="Auteur" value="<?= htmlspecialchars($_POST['auteur'] ?? '') ?>">
            <button type="submit" name="rechercher">Rechercher</button>
        </form>
    </section>

    <section class="patient-books">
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
                        <td>
                            <a href="index.php?action=detail-livre&id=<?= $livre['id'] ?>">
                                <?= htmlspecialchars($livre['titre']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td><?= htmlspecialchars($livre['date_sortie']) ?></td>
                        <td><?= htmlspecialchars(mb_substr($livre['resume'] ?? '', 0, 60)) ?>…</td>
                        <td class="actions-cell">
                            <form method="GET" action="index.php">
                                <input type="hidden" name="action" value="emprunter">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($livre['id']) ?>">
                                <button type="submit" class="btn-primary" style="padding:5px 12px; font-size:13px;">Emprunter</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($livres)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:20px;">Aucun livre trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
