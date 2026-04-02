<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
    <h1>Bienvenue</h1>
    <a href="register.php">➕ Ajouter étudiant</a>
    <a href="list.php">📋 Voir étudiants</a>
    <a href="logout.php">🚪 Se déconnecter</a>
</div>