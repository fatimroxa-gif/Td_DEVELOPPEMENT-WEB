<?php
session_start();
require '../includes/fonctions.php';
$erreur ='';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $vendeuse = lirejson('vendeuses.json');
    $id = trim($_POST['identifiant'] ?? '');
    $mdp = trim($_POST['mot_de_passe'] ?? '');
    
    if($id === $vendeuse['identifiant'] && password_verify($mdp, $vendeuse['mot_de_passe'])){
        $_SESSION['connecte'] = true;
        header('location : articles.php');
        exit;
        }
    $erreur = "Identifiant ou mot de passe incorrect.";
    }
?>