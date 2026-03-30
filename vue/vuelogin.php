<link rel="stylesheet" type="text/css" href="css/login.css">
<div class="main-login-wrapper">
  <div class="login-container">
    <h2>Connexion</h2>

    <?php if (!empty($message)): ?>
        <p class="message <?= $messageType ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Nom d'utilisateur ou email" required
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <div class="register-link">
        <p>Pas encore de compte ? <a href="index.php?action=newuser">Créer un compte</a></p>
    </div>
  </div>
</div>
