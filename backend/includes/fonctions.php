<?php
function lirejson($fichier){
    $chemin = __DIR__ . '/../data/' . $fichier;
        if (!file_exists($chemin)) return [];
        return json_decode(file_get_contents($chemin), true) ??[] ;
    }

function ecrirejson($fichier ,$donnees){
    $chemin =__DIR__. '/../data/' . $fichier;
    file_put_contents($chemin, json_encode ( $donnees, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE), LOCKED_EX);
}

function nettoyer($texte){
    return htmlspecialchars(trim($texte));
}