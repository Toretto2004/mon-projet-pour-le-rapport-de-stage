<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Connexion - ESTAD</title>
</head>
<body>
<?php
    $etat = "";
    if (isset($_GET['state'])) {
        $etat = htmlspecialchars(strip_tags($_GET['state']));
    }
?>

<header>
    <div><img src="assets/images/chapeau.png" alt="Logo ESTAD"></div>
    <span>ESTAD<span style="font-size: 12px;">(Ecole Supérieur des Techniques Avancées pour le
            Developpement)</span></span>
</header>

<div class="wrapper"> 
    <form action="check_rights.php" method="post">
        <h1>Connexion</h1>
        <div class="input-box">
            <i class="fas fa-user"></i>
            <input name="pseudo" type="text" placeholder="Nom d'utilisateur" required>
        </div> 
        <div class="input-box">
            <i class="fas fa-lock"></i>
            <input name="mot_de_passe" type="password" placeholder="Mot de passe" required>
        </div>  

        <div class="remember-forgot">
            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Se souvenir de moi</label>
            </div>
            <a href="#" class="forgot-password">Mot de passe oublié ?</a>
        </div>

        <?php
        if ($etat === 'error') {
            echo '<div class="D2"><p>Erreur: Identifiant ou mot de passe incorrect</p></div>';
        }
        ?>

        <button type="submit" class="btn">Se connecter</button>
    </form>
</div>

<footer>
    <div><img src="assets/images/chapeau.png" alt="Logo ESTAD"></div>
    <span>copyright&copy; <?php echo date("Y");?> ESTAD University</span>
</footer>
</body>
</html>
