<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupération des champs et protection contre injections
    $nom = htmlspecialchars(strip_tags($_POST['name']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $telephone = htmlspecialchars(strip_tags($_POST['phone']));
    $message = htmlspecialchars(strip_tags($_POST['message']));

    // Adresse email où tu veux recevoir les messages
    $to = "contact@hauracy.com"; // <-- remplace par ton email
    $subject = "Nouveau message depuis Hauracy Assurances";

    // Contenu de l'email
    $body = "Nom : $nom\nEmail : $email\nTéléphone : $telephone\n\nMessage :\n$message";

    // En-têtes
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Envoi
    if (mail($to, $subject, $body, $headers)) {
        // Message envoyé avec succès
        echo "<script>alert('Merci ! Votre message a été envoyé avec succès.'); window.location='/assurances';</script>";
    } else {
        echo "<script>alert('Erreur : votre message n\\'a pas pu être envoyé.'); window.history.back();</script>";
    }
} else {
    // Si accès direct au fichier PHP
    header("Location: /assurances");
    exit();
}
?>
