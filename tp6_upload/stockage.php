<?php
$dossier = dirname($_SERVER['DOCUMENT_ROOT']) . '/tp_php_mysql_depots';

function nomValide($nom)
{
    return preg_match('/\A[a-f0-9]{24}_[A-Za-z0-9_-]{1,60}\.(jpg|jpeg|png|pdf)\z/', $nom) === 1;
}

function deposer($fichier, $dossier)
{
    $code = $fichier['error'] ?? UPLOAD_ERR_NO_FILE;
    $erreurs = [
        UPLOAD_ERR_INI_SIZE => 'Fichier trop volumineux pour le serveur.',
        UPLOAD_ERR_FORM_SIZE => 'Fichier trop volumineux pour le formulaire.',
        UPLOAD_ERR_PARTIAL => 'Transfert incomplet.',
        UPLOAD_ERR_NO_FILE => 'Choisissez un fichier.',
        UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire absent.',
        UPLOAD_ERR_CANT_WRITE => 'Écriture impossible.',
        UPLOAD_ERR_EXTENSION => 'Transfert bloqué par PHP.',
    ];
    if (!is_int($code)) {
        return 'Choisissez un seul fichier.';
    }
    if ($code !== UPLOAD_ERR_OK) {
        return $erreurs[$code] ?? 'Erreur de transfert.';
    }
    if ($fichier['size'] === 0 || $fichier['size'] > 2 * 1024 * 1024) {
        return 'Le fichier est vide ou dépasse 2 Mio.';
    }
    $types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($fichier['tmp_name']);
    if (!isset($types[$extension]) || $types[$extension] !== $mime) {
        return 'Format refusé.';
    }
    $base = pathinfo($fichier['name'], PATHINFO_FILENAME);
    $base = preg_replace('/[^A-Za-z0-9_-]+/', '-', $base);
    if ($base === '') {
        $base = 'fichier';
    }
    $nom = bin2hex(random_bytes(12)) . '_' . substr($base, 0, 60) . '.' . $extension;
    if (!move_uploaded_file($fichier['tmp_name'], $dossier . '/' . $nom)) {
        return 'Enregistrement impossible.';
    }
    return '';
}
