<?php 
require '../includes/fonctions.php';
header ('Content-Type: application/json;  charset=UTF-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    http_response_code(405);
    exit (json_encode(['success' => false, 'eurreurs' => ['Méthode non autorisée']]));
}

$donnees = json_decode(file_get_contents('php://input'), true);
$nom = trim($donnees['nom'] ?? '');
$telephone = trim($donnees['telephone'] ?? '');
$lieu = trim($donnees['lieu'] ?? '');
$panier = $donnees['panier'] ?? [];

$erreurs =[];
if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';
if (!preg_match('/^[0-9 +]{8,15}$/', $telephone)) $erreurs[] = 'Le numéro de téléphone est invalide.';
if ($lieu === '') $erreurs[] = 'Le lieu de livraison est obligatoire.';
if (empty($panier)) $erreurs[] = 'Le panier est vide.';

if($erreurs){
    http_response_code(400);
    exit(json_encode(['success' => false, 'erreurs' => $erreurs]));
}

$articles = lirejson('articles.json');
$total = 0; 
$lignes = [];
    foreach($panier as $ligne){
        foreach($articles as $a){
            if ($a['id'] === $ligne['id']){
                $qte = max(1, (int)$ligne['quantite']);
                $lignes[] = [
                    'nom' => $a['nom'],
                    'prix' => $a['prix'],
                    'quantite' => $qte,
                ];
                $total += $a['prix'] * $qte;
            }
        }
    }

$commandes = lirejson('commandes.json');
$commandes = [
    'id' => count($commandes) + 1,
    'date' => date('Y-m-d H:i:s'),
    'nom' => nettoyer($nom),
    'telephone' => nettoyer($telephone),
    'lieu' => nettoyer($lieu),
    'articles' => $lignes,
    'total' => $total
];
$commandes[] = $commande;
ecrirejson('commandes.json', $commandes);

echo json_encode(['success' => true, 'commande' => '$commande'], JSON_UNESCAPED_UNICODE);
