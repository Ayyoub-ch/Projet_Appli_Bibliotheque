<div class="logout-container">
    <div class="logout-icon">👋</div>
    <h1 class="logout-title">Au revoir !</h1>
    <p class="logout-message">
        Vous avez été déconnecté avec succès de La Plume Digitale.<br>
        Merci de votre visite et à bientôt !
    </p>
    
    <div class="countdown-container">
        <p class="countdown-text">Redirection automatique dans :</p>
        <div class="countdown" id="countdown">5</div>
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
    </div>
    
    <a href="index.php?action=login" class="btn-login-redirect">
        Retourner à la connexion
    </a>
</div>

<script>
    let seconds = 5;
    const countdownEl = document.getElementById("countdown");
    
    const interval = setInterval(function() {
        seconds--;
        countdownEl.textContent = seconds;
        
        // Effet de pulse sur le compteur
        countdownEl.classList.add('pulse');
        setTimeout(() => countdownEl.classList.remove('pulse'), 200);
        
        if (seconds <= 0) {
            clearInterval(interval);
            countdownEl.textContent = "Redirection...";
            window.location.href = "index.php?action=login";
        }
    }, 1000);
</script>