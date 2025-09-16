<?php
// Les en-têtes et pieds de page sont gérés par index.php
// On se contente d'afficher les informations d'accès

echo '<div class="acces-container">';
echo '<h1>Informations d\'accès</h1>';
echo '<div class="info-section">';
echo '<h2>Adresse</h2>';
echo '<p>123 Rue de la Bibliothèque<br>75001 Paris<br>France</p>';
echo '</div>';

echo '<div class="info-section">';
echo '<h2>Horaires d\'ouverture</h2>';
echo '<p>Lundi - Vendredi: 9h00 - 18h00<br>';
echo 'Samedi: 10h00 - 17h00<br>';
echo 'Dimanche: Fermé</p>';
echo '</div>';

echo '<div class="info-section">';
echo '<h2>Contact</h2>';
echo '<p>Téléphone: 01 02 03 04 05<br>';
echo 'Email: contact@laplumedigitale.com</p>';
echo '</div>';
echo '</div>';

// Ajouter les styles
echo '<style>
.acces-container { max-width: 800px; margin: 40px auto; padding: 20px; }
.info-section { margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; }
.info-section h2 { color: #5b4033; margin-bottom: 15px; }
</style>';
?>
