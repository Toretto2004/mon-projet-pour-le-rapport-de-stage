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

// Ajouter une Filière
if(isset($_POST['add_filière'])) {
    $filière = $_POST['Libelle'];

    if(!empty( $filière)) {
        $query = "INSERT INTO filieres (libelle) VALUES (:libelle);";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':libelle', $filière);
        
        if($stmt->execute()) {
            $message = 'Filiere ajouté avec succès';
        } else {
            $error = 'Erreur lors de l\'ajout de la Filiere'. $filière ;
        }
    } else {
        $error = 'Veuillez remplir le champs';
    }
}

// Supprimer une Filière
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM filieres WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    if($stmt->execute()) {
        $message = 'Filiere supprimé avec succès';
    } else {
        $error = 'Erreur lors de la suppression de la Filiere';
    }
}




// Requête pour récupérer les filieres
$query = " SELECT id,
   libelle AS filiere
   FROM
    `filieres`";
$stmt = $db->prepare($query);
$stmt->execute();

$filière = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/filière.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Filières</title>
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
                <h1><?php echo 'Gestion des filières'; ?></h1>
            </header>
            <div class="content">
                <?php if($message): ?>
                    <div class="message"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
            <div class="content">
                <h1>Ajouter des filières</h1>

                <form method="post" action="filière.php">
                <input type="text" name="Libelle" placeholder="Libelle"> <br>
                <button type = "submit" name="add_filière">Ajouter</button>
                </form>
               
                <h1>Liste des filières</h1>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>libelle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($filière as $filiere): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($filiere['id'] ?? 'N/A'); ?></td>
                           <td><?php echo htmlspecialchars($filiere['filiere'] ?? 'N/A'); ?></td>
                           <td>
                                <a href="edit_filiere.php?id=<?php echo htmlspecialchars($filiere['id']); ?>" class="edit-link">
                                    Modifier
                                </a>
                                <a href="filière.php?delete=<?php echo htmlspecialchars($filiere['id']); ?>" class="delete-link" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette filiere?')">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
          const menu_hamburger = document.querySelector(".hamburger-menu")
          const container  = document.querySelector(".sidebar")
          menu_hamburger.addEventListener('click',()=>(
            container.classList.toggle('mobile-menu')
          ))
    </script>
</body>
</html>