<?php
session_start();

// Inclure le fichier de connexion
include_once 'db_connection.php';

// Créer une instance de la classe Database
$database = new Database();
$db = $database->getConnection();

// Récupérer l'ID de l'utilisateur à supprimer
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: user_management.php');
    exit();
}

try {
    // Vérifier si l'utilisateur existe
    $check_query = "SELECT id FROM utilisateurs WHERE id = :id";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':id', $id);
    $check_stmt->execute();

    if ($check_stmt->rowCount() > 0) {
        // Supprimer l'utilisateur
        $query = "DELETE FROM utilisateurs WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = 'Utilisateur supprimé avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression de l\'utilisateur';
        }
    } else {
        $_SESSION['error'] = 'Utilisateur non trouvé';
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Erreur lors de la suppression de l\'utilisateur';
}

// Rediriger vers la page de gestion des utilisateurs
header('Location: user_management.php');
exit(); 