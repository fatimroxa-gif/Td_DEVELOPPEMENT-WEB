<?php
$chemin = DIR . '/../data/articles.json';
echo "Chemin : " . realpath($chemin) . "<br>";
echo "Existe : " . (file_exists($chemin) ? 'oui' : 'non') . "<br>";
$contenu = file_get_contents($chemin);
echo "Taille : " . strlen($contenu) . " octets<br>";
json_decode($contenu);
echo "Erreur JSON : " . json_last_error_msg();