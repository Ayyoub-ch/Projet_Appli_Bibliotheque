<link rel="stylesheet" href="css/newUser.css">
<div class="main-register-wrapper">
  <div class="register-container">
    <h2>Créer un compte</h2>

    <div class="message-container">
      <?php if (!empty($message)): ?>
          <p class="message <?= $messageType ?>"><?= htmlspecialchars($message) ?></p>

          <?php if ($messageType === 'success'): ?>
              <div class="redirection-container">
                  <p>Redirection vers la connexion...</p>
                  <script>
                    setTimeout(() => {
                        window.location.href = '../index.php?action=login';
                    }, 3000);
                  </script>
              </div>
          <?php endif; ?>
      <?php endif; ?>
    </div>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Nom d'utilisateur (min. 3 caractères)" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        <input type="password" name="password" placeholder="Mot de passe (min. 6 caractères)" required>
        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>
        <button type="submit">Créer le compte</button>
    </form>

    <div class="login-link">
        <p>Vous avez déjà un compte ? <a href="../index.php?action=login">Se connecter</a></p>
    </div>
  </div>
</div>