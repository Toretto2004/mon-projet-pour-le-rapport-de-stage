<?php
session_start();
$greeting = '';
if(isset($_SESSION['nom']) && isset($_SESSION['prenom'])) {
    $greeting = 'Bienvenue ' . $_SESSION['prenom'] . ' ' . $_SESSION['nom'];
} else {
    $greeting = 'Les variables de session ne sont pas définies.';
}

// Inclure le fichier de connexion
include_once 'db_connection.php';

// Créer une instance de la classe Database
$database = new Database();
$db = $database->getConnection();

// Variables pour les messages
$message = '';
$error = '';
// Valider un étudiant
if(isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $query = "UPDATE etudiants SET statut = 'Validé' WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    if($stmt->execute()) {
        $message = 'Etudiant validé avec succès';
    } else {
        $error = 'Erreur lors de la validation de l\'etudiant';
    }
}

// Refuser un étudiant
if(isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $query = "UPDATE etudiants SET statut = 'Refusé' WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    if($stmt->execute()) {
        $message = 'Etudiant refusé avec succès';
    } else {
        $error = 'Erreur lors du refus de l\'etudiant';
    }
}

// Requête pour récupérer les étudiants
$query = "
    SELECT 
        e.id, 
        e.prenom, 
        e.deuxieme_prenom, 
        e.nom_de_famille, 
        e.sexe, 
        e.date_de_naissance, 
        e.email, 
        e.telephone, 
        s.libelle AS specialite, 
        e.nationalite, 
        e.matricule, 
        e.annee, 
        e.numero_ordre, 
        e.cycle, 
        e.niveau, 
        tf.libelle AS type_formation, 
        f.libelle AS filiere
    FROM 
        etudiants e
    LEFT JOIN 
        specialites s ON e.specialite_id = s.id
    LEFT JOIN 
        typesformation tf ON e.type_formation_id = tf.id
    LEFT JOIN 
        filieres f ON e.filiere_id = f.id
    WHERE statut = 'En attente' OR statut IS NULL   
";
$stmt = $db->prepare($query);
$stmt->execute();

$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des étudiants - ESTAD</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/student_list.css">
    <link rel="stylesheet" href="assets/css/waiting_student_list.css">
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
                <h1><?php echo 'Les étudiants à valider'; ?></h1>
            </header>
            <div class="content">
                <?php if($message): ?>
                    <div class="message"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <h1>Liste des étudiants d'ESTAD</h1>
                <table>
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nom & Prénom</th>
                            <th>Matricule</th>
                            <th>Type de formation</th>
                            <th>Filière</th>
                            <th>Spécialité</th>
                            <th>Cycle</th>
                            <th>Niveau</th>
                            <th>Sexe</th>
                            <th>Date de naissance</th>
                            <th>E-mail</th>
                            <th>Téléphone</th>
                            <th>Nationalité</th>
                            <th>Année</th>
                            <th>Numéro d'ordre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($etudiants as $etudiant): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($etudiant['id'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars(($etudiant['prenom'] ?? '') . ' ' . ($etudiant['deuxieme_prenom'] ?? '') . ' ' . ($etudiant['nom_de_famille'] ?? '')) ?: 'N/A'; ?></td>
                            <td><?php echo htmlspecialchars($etudiant['matricule'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['type_formation'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['filiere'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['specialite'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['cycle'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['niveau'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['sexe'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['date_de_naissance'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['email'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['telephone'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['nationalite'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['annee'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($etudiant['numero_ordre'] ?? 'N/A'); ?></td>
                            <td>
                                <a href="waiting_student_list.php?reject=<?php echo htmlspecialchars($etudiant['id']); ?>" class="reject-link" onclick="return confirm('Êtes-vous sûr de vouloir refuser cet étudiant ?')">Refuser</a>
                                <a href="waiting_student_list.php?approve=<?php echo htmlspecialchars($etudiant['id']); ?>" class="validate-link">Valider</a>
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
