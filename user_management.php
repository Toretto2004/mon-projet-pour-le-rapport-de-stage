<?php
session_start();

// Inclure le fichier de connexion
include_once 'db_connection.php';

// Créer une instance de la classe Database
$database = new Database();
$db = $database->getConnection();

// Variables pour les messages
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';

// Nettoyer les messages de session
unset($_SESSION['message']);
unset($_SESSION['error']);

// Ajouter un utilisateur
if(isset($_POST['add_user'])) {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $pseudo = $_POST['pseudo'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);
    $profession = $_POST['profession'];
    $role = $_POST['role'];

    if(!empty($prenom) && !empty($nom) && !empty($pseudo) && !empty($mot_de_passe)) {
        // Vérifier si le pseudo existe déjà
        $check_query = "SELECT id FROM utilisateurs WHERE pseudo = :pseudo";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':pseudo', $pseudo);
        $check_stmt->execute();

        if($check_stmt->rowCount() > 0) {
            $error = 'Ce pseudo est déjà utilisé';
        } else {
            $query = "INSERT INTO utilisateurs (prenom, nom, profession, role_id, pseudo, mot_de_passe) VALUES (:prenom, :nom, :profession, :role, :pseudo, :mot_de_passe);";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':profession', $profession);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':pseudo', $pseudo);
            $stmt->bindParam(':mot_de_passe', $mot_de_passe_hash);
            
            if($stmt->execute()) {
                $message = 'Utilisateur ajouté avec succès';
            } else {
                $error = 'Erreur lors de l\'ajout de l\'utilisateur';
            }
        }
    } else {
        $error = 'Veuillez remplir tous les champs';
    }
}

// Supprimer un utilisateur
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM utilisateurs WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    if($stmt->execute()) {
        $message = 'Utilisateur supprimé avec succès';
    } else {
        $error = 'Erreur lors de la suppression de l\'utilisateur';
    }
}

// Requête pour récupérer les utilisateurs
$query = "SELECT u.id id, nom, prenom, profession, role_id, pseudo, r.libelle libelle FROM utilisateurs u INNER JOIN role r on r.id = u.role_id";
$stmt = $db->prepare($query);
$stmt->execute();

$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - ESTAD</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/user_management.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <div class="container">
        <div class="sidebar">
            <h2>EU-DASHBOARD</h2>
            <ul>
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
                <h1>Gestion des utilisateurs</h1>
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

                <h2>Ajouter un utilisateur</h2>
                <form method="post" action="user_management.php">
                    <div class="form-group">
                        <input type="text" name="prenom" placeholder="Prénom" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="nom" placeholder="Nom" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="pseudo" placeholder="Pseudo" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="profession" placeholder="Profession" required>
                    </div>
                    <div class="form-group">
                        <select name="role" required>
                            <option value="">Sélectionner un rôle</option>
                            <option value="1">Super Administrateur</option>
                            <option value="2">Administrateur</option>
                        </select>
                    </div>
                    <button type="submit" name="add_user">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                </form>

                <h2>Liste des utilisateurs</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom & Prénom</th>
                            <th>Profession</th>
                            <th>Rôle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($utilisateurs as $utilisateur): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($utilisateur['id']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['profession']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['libelle']); ?></td>
                            <td>
                                <div class="action-links">
                                    <a href="edit_user.php?id=<?php echo htmlspecialchars($utilisateur['id']); ?>" class="edit-link">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="delete_user.php?id=<?php echo htmlspecialchars($utilisateur['id']); ?>" class="delete-link" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </a>
                                </div>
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
