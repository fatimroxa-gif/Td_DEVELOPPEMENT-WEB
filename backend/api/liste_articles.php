<?php 
require '../includes/fonctions.php';
header ('Content-Type: application/json;  charset=UTF-8');
echo json_encode(lirejson('articles.json'), JSON_UNESCAPED_UNICODE);