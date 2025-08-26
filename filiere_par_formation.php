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

// Ajouter une relation
if(isset($_POST['add_relation'])) {
    $relation = $_POST['Libelle'];
    $filiere = $_POST['filiere'];

    if(!empty($relation) && !empty($filiere)) {
        $query = "INSERT INTO filierespartypesformation (type_formation_id,filiere_id ) VALUES (:type_formation_id,:filiere_id);";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':type_formation_id', $relation);
        $stmt->bindParam(':filiere_id', $filiere);

        if($stmt->execute()) {
            $message = 'Relation ajouté avec succès';
        } else {
            $error = 'Erreur lors de l\'ajout de la relation'. $relation . $filiere;
        }
    } else {
        $error = 'Veuillez remplir le champs';
    }
}

// Supprimer une relation
if(isset($_GET['delete_type']) && isset($_GET['delete_filiere'])) {
    $id_type = $_GET['delete_type'];
    $id_filiere = $_GET['delete_filiere'];
    $query = "DELETE FROM filierespartypesformation WHERE type_formation_id = :type_formation_id And filiere_id = :filiere_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':type_formation_id', $id_type);
    $stmt->bindParam(':filiere_id', $id_filiere);
    if($stmt->execute()) {
        $message = 'Relation supprimée avec succès';
    } else {
        $error = 'Erreur lors de la suppression de la relation';
    }
}




// Requête pour récupérer les relations
$query = "SELECT   tf.id AS type_formation_id, f.id AS filiere_id, tf.libelle AS type_formation, 
        f.libelle AS filiere
    FROM 
        filierespartypesformation
    LEFT JOIN 
        typesformation tf ON type_formation_id = tf.id
    LEFT JOIN 
        filieres f ON filiere_id = f.id;";
$stmt = $db->prepare($query);
$stmt->execute();
$relation = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ajouter une Formation
if(isset($_POST['add_formation'])) {
    $typesformation = $_POST['Libelle'];

    if(!empty( $typesformation)) {
        $query = "INSERT INTO typesformation (libelle) VALUES (:libelle);";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':libelle', $typesformation);
        
        if($stmt->execute()) {
            $message = 'Formation ajouté avec succès';
        } else {
            $error = 'Erreur lors de l\'ajout de la Formation'. $typesformation ;
        }
    } else {
        $error = 'Veuillez remplir le champs';
    }
}

// Requête pour récupérer les formations
$query = " SELECT id,
   libelle AS types_formation 
   FROM
    `typesformation`";
$stmt = $db->prepare($query);
$stmt->execute();
$typesformation = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Ajouter une Filière
if(isset($_POST['add_filière'])) {
    $filière = $_POST['libelle'];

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
    <link rel="stylesheet" href="assets/css/filiere_par_formation.css">
    <title>Filière par type de formation</title>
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
                <h1><?php echo 'Gestion des relations type de formation - filière'; ?></h1>
            </header>
            <div class="content">
                <?php if($message): ?>
                    <div class="message"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>

            <div class="content">
                <form method="post" action="filiere_par_formation.php">
                    <h1>Ajouter une relation</h1>
                    <h4>Type de formation</h4>
                    <select  name="Libelle" id="">
                        <option value="">Choisissez un type de formation</option>
                        <?php foreach( $typesformation as $fr): ?>
                        <option value="<?php echo htmlspecialchars($fr['id']); ?>">
                            <?php echo htmlspecialchars($fr['types_formation']?? 'N/A'); ?>
                        </option>
                        <?php endforeach; ?>
                    </select> <br>

                    <h4>Filières</h4> 
                           <select name="filiere" id="" size="5">
                           <?php foreach($filière AS $f):  ?>
                     <option value="<?php echo htmlspecialchars($f['id']); ?>">
                        <?php echo htmlspecialchars($f['filiere']?? 'N/A'); ?>
                    </option>   
                    <?php endforeach; ?>
                            </select>
                    <button type = "submit" name="add_relation">Ajouter</button>
                </form>
               
                <h1>Liste des formations et leurs filières</h1>
                <div class="formations-list">
                    <?php 
                    // Grouper les relations par type de formation
                    $formations_grouped = [];
                    foreach($relation as $rlt) {
                        $formations_grouped[$rlt['type_formation_id']][] = $rlt;
                    }
                    
                    foreach($typesformation as $formation): 
                        $formation_id = $formation['id'];
                        $has_filieres = isset($formations_grouped[$formation_id]);
                    ?>
                    <div class="formation-item">
                        <div class="formation-header" onclick="toggleFiliere(<?php echo $formation_id; ?>)">
                            <h3><?php echo htmlspecialchars($formation['types_formation'] ?? 'N/A'); ?></h3>
                            <span class="toggle-icon">▼</span>
                        </div>
                        <div class="filiere-list" id="filiere-<?php echo $formation_id; ?>">
                            <?php if($has_filieres): ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Filière</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($formations_grouped[$formation_id] as $filiere): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($filiere['filiere'] ?? 'N/A'); ?></td>
                                            <td>
                                                <a href="filiere_par_formation.php?delete_type=<?php echo htmlspecialchars($filiere['type_formation_id']); ?>&delete_filiere=<?php echo htmlspecialchars($filiere['filiere_id']); ?>" class="delete-link" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette filière de la formation?')">Supprimer</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p class="no-filiere">Aucune filière associée</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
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
    const container = document.querySelector(".sidebar")
    menu_hamburger.addEventListener('click',()=>(
        container.classList.toggle('mobile-menu')
    ))

    function toggleFiliere(formationId) {
        const filiereList = document.getElementById(`filiere-${formationId}`);
        const toggleIcon = filiereList.previousElementSibling.querySelector('.toggle-icon');
        
        if (filiereList.style.display === 'none' || !filiereList.style.display) {
            filiereList.style.display = 'block';
            toggleIcon.textContent = '▼';
        } else {
            filiereList.style.display = 'none';
            toggleIcon.textContent = '▶';
        }
    }
</script>
</html>
