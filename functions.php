<?php
session_start();

// Vérifier si la session étudiants existe, sinon créer tableau initial
if(!isset($_SESSION['etudiants'])){
    $_SESSION['etudiants'] = [
        ["nom" => "Nzey", "prenom" => "Deborah", "email" => "deborah@example.com", "password" => "1234"],
        ["nom" => "Bamfumu", "prenom" => "Miradie", "email" => "miradie@example.com", "password" => "abcd"]
    ];
}

// Ajouter un étudiant
function ajouterEtudiant($nom, $prenom, $email, $password) {
    $_SESSION['etudiants'][] = ["nom"=>$nom, "prenom"=>$prenom, "email"=>$email, "password"=>$password];
}

// Vérifier login
function verifierLogin($email, $password) {
    foreach($_SESSION['etudiants'] as $e){
        if($e['email'] == $email && $e['password'] == $password){
            return true;
        }
    }
    return false;
}

// Lister étudiants
function getEtudiants(){
    return $_SESSION['etudiants'];
}
?>