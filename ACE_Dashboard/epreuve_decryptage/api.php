<?php
// Fichier : api.php
// Ce fichier remplace le server.js pour fonctionner sur WAMP

header('Content-Type: application/json');

// Fonction de chiffrement ROT13
function rot13Encrypt($text) {
    return str_rot13($text);
}

// Fonction d'inversion
function reverseEncrypt($text) {
    return strrev($text);
}

// Données des Logs
// NOTE IMPORTANTE : J'ai mis le code "CRYPTOKEY" ici pour qu'il corresponde à ton Dashboard !
$logsEnClair = [
    [
        "id" => 1,
        "timestamp" => "2025-12-06T10:42:00Z",
        "type" => "SECURITÉ",
        "content" => "Tentative d'injection SQL sur l'interface de connexion depuis une IP douteuse.",
        "method" => "ROT13"
    ],
    [
        "id" => 2,
        "timestamp" => "2025-12-06T10:45:30Z",
        "type" => "ACCÈS",
        "content" => "Connexion de l'utilisateur 'admin_sec' depuis une adresse suspecte. Clé non valide.",
        "method" => "ROT13"
    ],
    [
        "id" => 3,
        "timestamp" => "2025-12-06T10:49:15Z",
        "type" => "RÉSEAU",
        // C'EST ICI QUE SE TROUVE LE FLAG CACHÉ
        "content" => "Instabilité critique. Saturation du trafic L.U.M.E.N. Le code de validation est : CRYPTOKEY. Rétablir le protocole BGP immédiatement.",
        "method" => "ROT13"
    ],
    [
        "id" => 4,
        "timestamp" => "2025-12-06T10:55:01Z",
        "type" => "SYSTÈME",
        "content" => "Surcharge CPU sur le serveur de logs. Le service Apache a été redémarré avec succès.",
        "method" => "INVERSION"
    ],
    [
        "id" => 5,
        "timestamp" => "2025-12-06T11:01:22Z",
        "type" => "ACCÈS",
        "content" => "Tentative d'escalade de privilèges via un script shell inconnu sur le port 22.",
        "method" => "ROT13"
    ],
    [
        "id" => 6,
        "timestamp" => "2025-12-06T11:05:45Z",
        "type" => "SÉCURITÉ",
        "content" => "Alerte : Signature de virus inconnue trouvée dans le répertoire temporaire de l'utilisateur.",
        "method" => "ROT13"
    ]
];

// Traitement et chiffrement
$logsCryptes = [];

foreach ($logsEnClair as $log) {
    $encryptedContent = $log['content'];

    if ($log['method'] === 'ROT13') {
        $encryptedContent = rot13Encrypt($log['content']);
    } elseif ($log['method'] === 'INVERSION') {
        $encryptedContent = reverseEncrypt($log['content']);
    }

    $logsCryptes[] = [
        "id" => $log['id'],
        "timestamp" => $log['timestamp'],
        "type" => $log['type'],
        "encrypted_content" => $encryptedContent
    ];
}

// Envoi du résultat au Javascript
echo json_encode($logsCryptes);
?>