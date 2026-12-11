<?php
session_name('TP5MEMBRE');
require __DIR__ . '/../commun.php';

if (!isset($_SESSION['membre'])) {
    aller('index.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_unset();
    session_destroy();
    aller('index.php');
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Profil</title>
<h1>Bienvenue <?= e($_SESSION['membre']['nom']) ?></h1>
<p>Identifiant : <?= e($_SESSION['membre']['identifiant']) ?></p>
<form method="post">
    <?php jeton(); ?>
    <button>Se déconnecter</button>
</form>
</html>
