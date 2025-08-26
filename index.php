<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admission à l'ESTAD University - Rejoignez l'excellence académique">
    <title>Admission À L'ESTAD UNIVERSITY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Glowing effects -->
    <div class="glow" style="top: 20%; left: 20%;"></div>
    <div class="glow" style="top: 60%; right: 20%;"></div>
    <div class="glow" style="bottom: 30%; left: 40%;"></div>

    <!-- Social Media Links -->
    <div class="social-links">
        <a href="#" aria-label="Facebook" class="social-link">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" aria-label="LinkedIn" class="social-link">
            <i class="fab fa-linkedin-in"></i>
        </a>
        <a href="#" aria-label="YouTube" class="social-link">
            <i class="fab fa-youtube"></i>
        </a>
        <a href="#" aria-label="Instagram" class="social-link">
            <i class="fab fa-instagram"></i>
        </a>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <p class="innovation-text">Construisez votre avenir avec nous</p>
        <h1 class="title">Admission À L'ESTAD UNIVERSITY</h1>
        <p class="subtitle">Excellence académique • Innovation • Leadership</p>
        <div class="buttons">
            <a href="formulaire.php" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> S'inscrire
            </a>
            <a href="contact.php" class="btn btn-secondary">
                <i class="fas fa-envelope"></i> Nous contacter
            </a>
        </div>
    </main>

    <script>
        // Animation des effets lumineux
        document.addEventListener('mousemove', (e) => {
            const glows = document.querySelectorAll('.glow');
            glows.forEach((glow, index) => {
                const speed = index * 0.1 + 0.1;
                const x = (e.clientX - window.innerWidth / 2) * speed;
                const y = (e.clientY - window.innerHeight / 2) * speed;
                glow.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        // Animation des boutons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>