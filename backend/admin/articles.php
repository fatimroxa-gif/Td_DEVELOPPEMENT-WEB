<?php
require '../includes/fonctions.php';
require '../includes/auth.php';
$articles = lirejson('articles.json');
$erreurs = array();
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    if (($_POST['action'] ?? '') === 'ajouter'){
        $nom = trim($_POST['nom'] ?? '');
        $prix = (int)($_POST['prix'] ?? 0);
        if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';
        if ($prix <= 0) $erreurs[] = 'Le prix doit être supérieur à zéro.';
        
        $ext = strtolower(pathinfo($_FILES['image']['name'] ?? '', PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) $erreurs[] = 'Le format de l\'image est invalide.';

        if (!$eurreurs){
            $fichier ='uploads/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], '../' . $fichier);
            $ids = array_column($articles, 'id');
            $articles[] = [
                'id' => $ids ? max($ids) + 1 : 1,
                'nom' => nettoyer($nom),
                'prix' => $prix,
                'photo' => $fichier
            ];
            ecrirejson('articles.json', $articles);
            header('location: articles.php');
            exit;
        }
    }
    if (($_POST['action'] ?? '') === 'supprimer'){
        $id = (int)$_POST['id'];
        $articles = array_values(array_filter($articles, fn($a) => $a['id'] !== $id));
        ecrirejson('articles.json', $articles);
        header('location: articles.php');
        exit;
    }

}
?>