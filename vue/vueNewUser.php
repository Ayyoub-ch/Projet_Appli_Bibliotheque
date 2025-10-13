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
        <input type="text" name="username" placeholder="Nom d'utilisateur" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        
        <input type="email" name="email" placeholder="Adresse email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
        
        <div class="password-container">
            <input type="password" name="password" id="password" placeholder="Mot de passe" required>
            <div class="password-help">
                <small>Le mot de passe doit contenir :</small>
                <ul class="password-requirements">
                    <li id="length"> Au moins 12 caractères</li>
                    <li id="lowercase"> Une lettre minuscule</li>
                    <li id="uppercase"> Une lettre majuscule</li>
                    <li id="number"> Un chiffre</li>
                    <li id="special"> Un caractère spécial</li>
                </ul>
            </div>
        </div>
        
        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>
        
        <div class="terms-container">
            <label class="checkbox-container">
                <input type="checkbox" name="accept_terms" required <?= isset($_POST['accept_terms']) ? 'checked' : '' ?>>
                <span class="checkmark"></span>
                J'accepte les conditions d'utilisation
            </label>
        </div>
        
        <button type="submit">Créer le compte</button>
    </form>

    <div class="login-link">
        <p>Vous avez déjà un compte ? <a href="../index.php?action=login">Se connecter</a></p>
    </div>
  </div>
</div>