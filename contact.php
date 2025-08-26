<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - ESTAD UNIVERSITY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/contact.css">
   
</head>
<body>
    <!-- Back button -->
    <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Retour
    </a>

    <form class="contact-form" action="send-mail.php" method="POST" id="contactForm">
        <div class="glow glow-1"></div>
        <div class="glow glow-2"></div>

        <h2 class="form-title">Contactez-nous</h2>
        
        <div class="form-group">
            <label class="required">Votre demande concerne</label>
            <select name="demande" required>
                <option value="" disabled selected>Veuillez sélectionner</option>
                <option>S'inscrire au concours</option>
                <option>Inscription au Cycle Préparatoire</option>
                <option>Inscription en Formation initiale (Licence, Master, Doctorat)</option>
                <option>Inscription en Formation Continue</option>
                <option>Inscription à d'Autres Formations</option>
                <option>Obtenir des informations ou devenir partenaire</option>
            </select>
        </div>

        <div class="form-group">
            <label class="required">Nom</label>
            <input type="text" name="nom" required>
        </div>

        <div class="form-group">
            <label class="required">Prénom</label>
            <input type="text" name="prenom" required>
        </div>

        <div class="form-group">
            <label class="required">Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label class="required">Téléphone</label>
            <input type="tel" name="telephone" required>
        </div>

        <div class="form-group">
            <label class="required">Message</label>
            <textarea name="message" required></textarea>
        </div>

        <button type="submit" class="submit-btn">
            <span>Envoyer</span>
            <span class="loader"></span>
        </button>
    </form>

    <script>
        // Afficher les messages de succès/erreur
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success')) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-success';
            alert.innerHTML = '<i class="fas fa-check-circle"></i> Votre message a été envoyé avec succès !';
            document.querySelector('.contact-form').insertBefore(alert, document.querySelector('.form-title'));
        }

        // Animation du formulaire
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('.submit-btn');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });

        // Focus effects
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('focus', function() {
                this.closest('.form-group').querySelector('label').style.color = '#ff6b00';
            });

            element.addEventListener('blur', function() {
                this.closest('.form-group').querySelector('label').style.color = '';
            });
        });
    </script>
</body>
</html>
