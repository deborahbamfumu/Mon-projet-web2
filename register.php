<?php
include 'functions.php';

$msg = ""; // Message vide par défaut

if(isset($_POST['save'])){
    ajouterEtudiant($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['password']);
    $msg = "Étudiant ajouté ! Vous pouvez maintenant vous connecter.";
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
    <h2>Inscription</h2>

    <!-- Affichage du message -->
    <?php if($msg != "") { echo "<p style='color:green;text-align:center;'>$msg</p>"; } ?>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button name="save">Enregistrer</button>
    </form>

    <a href="index.php">Retour à la connexion</a>
</div>
