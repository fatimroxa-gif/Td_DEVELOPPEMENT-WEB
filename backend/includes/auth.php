<?php
session_start();
if (!isset($_SESSION['connecte']) || $_session['connecte'] !== true){
    header('location : connexion.php');
    exit;
}