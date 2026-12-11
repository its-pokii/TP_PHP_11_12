<?php
require __DIR__ . '/../commun.php';

$erreur = '';
if (isset($_POST['pseudo'])) {
    $pseudo = texte($_POST, 'pseudo');
    if ($pseudo !== '' && mb_strlen($pseudo) <= 30) {
        $_SESSION['pseudo_chat'] = $pseudo;
        aller('index.php');
    }
    $erreur = 'Choisissez un pseudo de 1 à 30 caractères.';
}
if (isset($_POST['message'], $_SESSION['pseudo_chat'])) {
    $message = texte($_POST, 'message');
    if ($message !== '' && mb_strlen($message) <= 500) {
        require __DIR__ . '/../bd.php';
        $requete = $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (?, ?)');
        $requete->execute([$_SESSION['pseudo_chat'], $message]);
        aller('index.php');
    }
    $erreur = 'Le message doit contenir entre 1 et 500 caractères.';
}
if (isset($_POST['quitter'])) {
    unset($_SESSION['pseudo_chat']);
    aller('index.php');
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Chat</title>
<h1>Chat</h1>
<p><?= e($erreur) ?></p>
<?php if (!isset($_SESSION['pseudo_chat'])): ?>
    <form method="post">
        <?php jeton(); ?>
        <label>Pseudo <input name="pseudo" maxlength="30" required></label>
        <button>Entrer</button>
    </form>
<?php else: ?>
    <p>Pseudo : <?= e($_SESSION['pseudo_chat']) ?></p>
    <iframe src="messages.php" title="Derniers messages" height="200"></iframe>
    <form method="post">
        <?php jeton(); ?>
        <label>Message <input name="message" maxlength="500" required></label>
        <button>Envoyer</button>
    </form>
    <form method="post">
        <?php jeton(); ?>
        <button name="quitter">Quitter</button>
    </form>
<?php endif; ?>
</html>
