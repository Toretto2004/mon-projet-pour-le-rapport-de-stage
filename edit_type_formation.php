<?php
session_start();

// Inclure le fichier de connexion
include_once 'db_connection.php';

// Créer une instance de la classe Database
$database = new Database();
$db = $database->getConnection();

// Variables pour les messages
$message = '';
$error = '';

// Récupérer l'ID de la formation à modifier
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: type_of_formation.php');
    exit();
}

// Récupérer les données de la formation
$query = "SELECT * FROM typesformation WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();
$formation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$formation) {
    header('Location: type_of_formation.php');
    exit();
}

// Traiter la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = $_POST['libelle'];

    if (!empty($libelle)) {
        $query = "UPDATE typesformation SET libelle = :libelle WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':libelle', $libelle);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $message = 'Type de formation modifié avec succès';
            // Rediriger après 2 secondes
            header('refresh:2;url=type_of_formation.php');
        } else {
            $error = 'Erreur lors de la modification du type de formation';
        }
    } else {
        $error = 'Veuillez remplir le champ';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/types_of_formations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Modifier le type de formation</title>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>EU-DASHBOARD</h2>
            <ul>
                <li><a href="eu_admin.php">Accueil</a></li>
                <li><a href="student_list.php">Les étudiants</a></li>
                <li><a href="user_management.php">Les utilisateurs</a></li>
                <li><a href="type_of_formation.php">Les formations</a></li>
                <li><a href="filière.php">Les filières</a></li>
                <li><a href="filiere_par_formation.php">Les filières par formation</a></li>
                <li><a href="specialite.php">Les spécialités</a></li>
                <li><a href="waiting_student_list.php">Les étudiants à valider</a></li>
                <li><a href="logout.php">Déconnexion</a></li>
            </ul>
        </div>
        <div class="main-content">
            <div class="hamburger-menu">
                <div class="line line-1"></div>
                <div class="line line-2"></div>
                <div class="line line-3"></div>
            </div>

            <header>
                <h1>Modifier le type de formation</h1>
            </header>

            <div class="content">
                <?php if($message): ?>
                    <div class="message">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if($error): ?>
                    <div class="error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="edit_type_formation.php?id=<?php echo htmlspecialchars($id); ?>">
                    <div class="form-group">
                        <label for="libelle">Libellé</label>
                        <input type="text" id="libelle" name="libelle" value="<?php echo htmlspecialchars($formation['libelle']); ?>" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        <a href="type_of_formation.php" class="cancel-btn">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const menu_hamburger = document.querySelector(".hamburger-menu")
        const container = document.querySelector(".sidebar")
        menu_hamburger.addEventListener('click',()=>(
            container.classList.toggle('mobile-menu')
        ))
    </script>
</body>
</html> 