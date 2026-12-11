<?php
require __DIR__ . '/../commun.php';
require __DIR__ . '/stockage.php';

$nom = texte($_GET, 'nom');
if (!nomValide($nom) || !is_file($dossier . '/' . $nom)) {
    http_response_code(404);
    exit('Fichier introuvable.');
}
header('Content-Type: application/octet-stream');
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: attachment; filename="' . substr($nom, 25) . '"');
readfile($dossier . '/' . $nom);
