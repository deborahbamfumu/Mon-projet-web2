<?php
session_start();
include 'functions.php';

$erreur = ""; // Message d'erreur vide

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(verifierLogin($email, $password)){
        $_SESSION['user'] = $email;
        header("Location: home.php");
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Connexion</h2>

    <!-- Affichage du message d'erreur -->
    <?php if($erreur != "") { echo "<p style='color:red;text-align:center;'>$erreur</p>"; } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button name="login">Se connecter</button>
    </form>

    <a href="register.php">Créer un compte</a>
</div>