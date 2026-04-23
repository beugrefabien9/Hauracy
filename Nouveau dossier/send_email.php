<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $message = nl2br(htmlspecialchars($_POST["message"]));

    $to = "beugrefabien9@gmail.com"; // Remplacez par votre email
    $subject = "Nouveau message de contact - $name";
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $email_content = "
        <html>
        <head>
            <title>Contact Form</title>
        </head>
        <body>
            <h2>Nouveau message de contact</h2>
            <p><strong>Nom:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Téléphone:</strong> $phone</p>
            <p><strong>Message:</strong><br>$message</p>
        </body>
        </html>
    ";

    // Envoi de l'email
    if (mail($to, $subject, $email_content, $headers)) {
        echo "<script>alert('Message envoyé avec succès!'); window.location.href='/contact';</script>";
    } else {
        echo "<script>alert('Échec de l'envoi du message.'); window.location.href='/contact';</script>";
    }
} else {
    header("Location: /contact");
    exit();
}
?>
