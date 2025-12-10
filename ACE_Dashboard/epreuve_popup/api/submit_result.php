<?php
// Fichier : C:\wamp64\www\ace_game\api\submit_result.php

// ... suite du code (génération du code etc) ...

header('Content-Type: application/json');
require_once '../db.php';

// On lit les données envoyées par le Javascript
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Pas de données']);
    exit;
}

$difficulty = $data['difficulty'];
$timeSpent = $data['timeSpent'];
$windowsClosed = $data['windowsClosed'];
$status = $data['status'];
$code = null;

// Si c'est une victoire, le serveur génère le code
if ($status === 'VICTOIRE') {
    $suffix = strtoupper(substr(md5(uniqid()), 0, 4));
    $code = "ACE-2025-" . $suffix;
}

// On enregistre dans la base de données
try {
    $stmt = $pdo->prepare("INSERT INTO game_logs (difficulty, time_spent, windows_closed, status, access_code) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$difficulty, $timeSpent, $windowsClosed, $status, $code]);
    
    // On renvoie la réponse au jeu (avec le code si victoire)
    echo json_encode(['success' => true, 'code' => $code]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>