<?php
//Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

// Fonction pour nettoyer les entrées
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et nettoyage des données
    $demande = cleanInput($_POST['demande']);
    $nom = cleanInput($_POST['nom']);
    $prenom = cleanInput($_POST['prenom']);
    $email = cleanInput($_POST['email']);
    $telephone = cleanInput($_POST['telephone']);
    $message = cleanInput($_POST['message']);
    
    // Validation des données
    $errors = [];
    
    if(empty($demande)) $errors[] = "Veuillez sélectionner l'objet de votre demande";
    if(empty($nom)) $errors[] = "Le nom est requis";
    if(empty($prenom)) $errors[] = "Le prénom est requis";
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
    if(empty($telephone)) $errors[] = "Le téléphone est requis";
    if(empty($message)) $errors[] = "Le message est requis";
    
    if(empty($errors)) {
        $mail = new PHPMailer(true);
        
        try {
            //Server settings
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'VOTRE_EMAIL@gmail.com'; // Remplacez par votre email Gmail
            $mail->Password   = 'VOTRE_MOT_DE_PASSE_APP'; // Remplacez par votre mot de passe d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';
            
            //Recipients
            $mail->setFrom('VOTRE_EMAIL@gmail.com', 'ESTAD University');
            $mail->addAddress('destinataire@estad.edu');
            $mail->addReplyTo($email, $nom . ' ' . $prenom);
            
            //Content
            $mail->isHTML(true);
            $mail->Subject = "Nouvelle demande de contact : $demande";
            
            // Corps du mail en HTML
            $mail->Body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1
