<link rel="stylesheet" href="css/statistique.css">

<div class="container">
    <h1>Statistiques des livres</h1>
    <p style="text-align:center; color:var(--muted); margin-bottom:20px;">
        Bienvenue, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
    </p>

    <div class="stats-nav">
        <a href="index.php?action=membre&tab=livres" class="btn-secondary">← Retour admin</a>
    </div>

    <div class="stats-overview">
        <div class="stat-card">
            <h3>Total des livres</h3>
            <p class="stat-number"><?= $totalLivres ?></p>
        </div>
    </div>

    <div class="stats-section">
        <h2>Répartition par genre</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>Genre</th><th>Nombre</th><th>Pourcentage</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($livresParGenre as $genre): ?>
                    <tr>
                        <td><?= htmlspecialchars($genre['nom_genre'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($genre['nombre']) ?></td>
                        <td><?= $totalLivres > 0 ? round(($genre['nombre'] / $totalLivres) * 100, 1) : 0 ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="stats-section">
        <h2>Livres par année de sortie</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>Année</th><th>Nombre</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($livresParAnnee as $annee): ?>
                    <tr>
                        <td><?= htmlspecialchars($annee['annee']) ?></td>
                        <td><?= htmlspecialchars($annee['nombre']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="stats-section">
        <h2>Top 10 des auteurs</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>Auteur</th><th>Nombre de livres</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($livresParAuteur as $auteur): ?>
                    <tr>
                        <td><?= htmlspecialchars($auteur['auteur']) ?></td>
                        <td><?= htmlspecialchars($auteur['nombre']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="stats-section">
        <h2>5 derniers livres ajoutés</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>Titre</th><th>Auteur</th><th>Date de sortie</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($livresRecents as $livre): ?>
                    <tr>
                        <td><?= htmlspecialchars($livre['titre']) ?></td>
                        <td><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td><?= htmlspecialchars($livre['date_sortie']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
