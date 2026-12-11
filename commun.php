<?php
session_start();

function e($valeur)
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function texte($tableau, $cle)
{
    $valeur = $tableau[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function aller($page)
{
    header('Location: ' . $page, true, 303);
    exit;
}

$_SESSION['jeton'] ??= bin2hex(random_bytes(24));

function jeton()
{
    echo '<input type="hidden" name="jeton" value="' . e($_SESSION['jeton']) . '">';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$_POST && !$_FILES) {
        exit('Envoi vide ou trop volumineux.');
    }
    if (!hash_equals($_SESSION['jeton'], texte($_POST, 'jeton'))) {
        http_response_code(403);
        exit('Rechargez le formulaire.');
    }
}
