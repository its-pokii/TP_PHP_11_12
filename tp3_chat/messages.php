<?php
require __DIR__ . '/../commun.php';
if (!isset($_SESSION['pseudo_chat'])) {
    http_response_code(403);
    exit;
}
require __DIR__ . '/../bd.php';
$requete = $pdo->query('SELECT pseudo, contenu, date_envoi FROM messages ORDER BY id DESC LIMIT 30');
$messages = array_reverse($requete->fetchAll());
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<meta http-equiv="refresh" content="4">
<title>Messages</title>
<?php foreach ($messages as $message): ?>
    <p><small><?= e($message['date_envoi']) ?></small>
       <strong><?= e($message['pseudo']) ?></strong> : <?= e($message['contenu']) ?></p>
<?php endforeach; ?>
</html>
