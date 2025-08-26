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

// Ajouter une Specialité
if(isset($_POST['add_specialite'])) {
    $specialite = $_POST['libelle'];
    $filiere = $_POST['filiere'];

    if(!empty( $specialite) && !empty($filiere)) {
        $query = "INSERT INTO specialites (libelle, filiere_id) VALUES (:libelle, :filiere_id);";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':libelle', $specialite);
        $stmt->bindParam(':filiere_id', $filiere);
        
        if($stmt->execute()) {
            $message = 'Specialite ajouté avec succès';
        } else {
            $error = 'Erreur lors de l\'ajout de la Specialité'. $specialite ;
        }
    } else {
        $error = 'Veuillez remplir le champs';
    }
}

// Supprimer une Specialité
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM specialites WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    if($stmt->execute()) {
        $message = 'Specialité supprimé avec succès';
    } else {
        $error = 'Erreur lors de la suppression de la Specialite';
    }
}




// Requête pour récupérer les specialites
$query = "SELECT s.id specialite_id, s.libelle  specialite, filiere_id,f.libelle filiere FROM specialites s LEFT JOIN filieres f ON f.id = filiere_id;";
$stmt = $db->prepare($query);
$stmt->execute();

$specialite = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
    <link rel="stylesheet" href="assets/css/specialite.css">
    <title>Les spécialités</title>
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
                <h1><?php echo 'Gestion des Specialités'; ?></h1>
            </header>

            <div class="content">
                <?php if($message): ?>
                    <div class="message"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                
            <div class="content">
                <h1>Ajouter une Specialite</h1>

                <form method="post" action="specialite.php">
                <h4>Les specialites</h4>
                <input type="text" name="libelle" placeholder="Entrer une Spécialité">
                    <h4>Filières</h4> 
                           <select name="filiere" id="">
                           <?php foreach($filière AS $f):  ?>
                     <option value="<?php echo htmlspecialchars($f['id']); ?>">
                        <?php echo htmlspecialchars($f['filiere']?? 'N/A'); ?>
                    </option>   
                    <?php endforeach; ?>
                            </select>
                    <button type = "submit" name="add_specialite">Ajouter</button>
                </form>
               
                <h1>Liste des specialites</h1>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Spécialité</th>
                            <th>Filière</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($specialite as $sp): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sp['specialite_id'] ?? 'N/A'); ?></td>
                           <td><?php echo htmlspecialchars($sp['specialite'] ?? 'N/A'); ?></td>
                           <td><?php echo htmlspecialchars($sp['filiere'] ?? 'N/A'); ?></td>
                           <td>
                           <a href="edit_specialite.php?id=<?php echo htmlspecialchars($sp['specialite_id']); ?>" class="edit-link">Modifier</a>
                                <a href="specialite.php?delete=<?php echo htmlspecialchars($sp['specialite_id']); ?>" class="delete-link" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette formation?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <footer>
        <div><img src="assets/images/chapeau.png" alt="Logo ESTAD"></div>
        <span>copyright&copy; <?php echo date("Y");?> ESTAD University</span>
    </footer>
</body>
<script>
          const menu_hamburger = document.querySelector(".hamburger-menu")
          const container  = document.querySelector(".sidebar")
          menu_hamburger.addEventListener('click',()=>(
            container.classList.toggle('mobile-menu')
          ))
    </script>
</html>
