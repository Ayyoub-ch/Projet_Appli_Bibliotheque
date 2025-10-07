<div class="container" style="position: relative;">
    <div class="logout-button" style="position: absolute; top: 20px; right: 20px;">
        <a href="index.php?action=logout"
           style="background-color: #e74c3c; color: #fff; padding: 8px 12px;
           border-radius: 5px; text-decoration: none; font-weight: bold;">
            Déconnexion
        </a>
    </div>

    <div class="back-button" style="position: absolute; top: 20px; left: 20px;">
        <a href="index.php?action=membre"
           style="background-color: var(--button-bg); color: var(--surface); padding: 8px 12px;
           border-radius: 5px; text-decoration: none; font-weight: bold;">
            ← Retour
        </a>
    </div>

    <h1>Statistiques des Livres</h1>
    <p>Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?> !</p>

    <div class="stats-overview">
        <div class="stat-card">
            <h3>Total des livres</h3>
            <p class="stat-number"><?= $totalLivres ?></p>
        </div>
    </div>

    <!-- Livres par genre -->
    <div class="stats-section">
        <h2>Répartition par genre</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Genre</th>
                        <th>Nombre de livres</th>
                        <th>Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livresParGenre as $genre): ?>
                        <tr>
                            <td><?= htmlspecialchars($genre['nom_genre'] ?? 'Genre inconnu') ?></td>
                            <td><?= htmlspecialchars($genre['nombre']) ?></td>
                            <td><?= round(($genre['nombre'] / $totalLivres) * 100, 1) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Livres par année -->
    <div class="stats-section">
        <h2>Livres par année de sortie</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Année</th>
                        <th>Nombre de livres</th>
                    </tr>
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

    <!-- Top auteurs -->
    <div class="stats-section">
        <h2>Top 10 des auteurs</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Auteur</th>
                        <th>Nombre de livres</th>
                    </tr>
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

    <!-- Livres récents -->
    <div class="stats-section">
        <h2>5 derniers livres ajoutés</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Date de sortie</th>
                    </tr>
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

