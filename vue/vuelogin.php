<div class="main-login-wrapper">
  <div class="login-container">
    <h2>Connexion</h2>

    <div class="message-container">
      <?php if (!empty($message)): ?>
          <p class="message <?= isset($messageType) ? $messageType : (strpos($message, '✅') !== false ? 'success' : 'error') ?>"><?= htmlspecialchars($message) ?></p>

          <?php if (!empty($_SESSION['connected']) && $_SESSION['connected'] === true): ?>
              <div class="redirection-container">
                  <p>Redirection en cours...</p>
                  <script> 
                    setTimeout(() => {
                        window.location.href = 'index.php?action=patient';
                    }, 2000);
                  </script>
              </div>
          <?php endif; ?>
      <?php endif; ?>
    </div>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Nom d'utilisateur ou email" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <div class="register-link">
        <p>Pas encore de compte ? <a href="../index.php?action=newuser">Créer un compte</a></p>
        <br><p>Vous ne vous en souvenez plus ? <a href="../index.php?action=setUser">Mot de passe oublié</a></p>
    </div>
  </div>
</div>
