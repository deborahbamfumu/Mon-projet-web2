<?php
include 'functions.php';
$etudiants = getEtudiants();
?>

<link rel="stylesheet" href="style.css">
<h2 style="text-align:center;">Liste des étudiants</h2>
<table>
<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Email</th>
</tr>
<?php foreach($etudiants as $e){ ?>
<tr>
    <td><?php echo $e['nom']; ?></td>
    <td><?php echo $e['prenom']; ?></td>
    <td><?php echo $e['email']; ?></td>
</tr>
<?php } ?>
</table>