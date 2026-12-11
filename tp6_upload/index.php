<?php
require __DIR__ . '/../commun.php';
require __DIR__ . '/stockage.php';

if (!is_dir($dossier) && !@mkdir($dossier, 0750) && !is_dir($dossier)) {
    exit('Impossible de créer le dossier de dépôt.');
}
$erreur = '';
if (isset($_POST['supprimer'])) {
    $nom = texte($_POST, 'supprimer');
    if (nomValide($nom) && @unlink($dossier . '/' . $nom)) {
        aller('index.php');
    }
    $erreur = 'Suppression impossible.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreur = deposer($_FILES['fichier'] ?? [], $dossier);
    if ($erreur === '') {
        aller('index.php');
    }
}

$noms = scandir($dossier);
if ($noms === false) {
    exit('Impossible de lire le dossier de dépôt.');
}
$fichiers = array_filter($noms, 'nomValide');
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Fichiers</title>
<h1>Fichiers</h1>
<p><?= e($erreur) ?></p>
<form method="post" enctype="multipart/form-data">
    <?php jeton(); ?>
    <label>JPG, PNG ou PDF (2 Mio maximum)
        <input type="file" name="fichier" accept=".jpg,.jpeg,.png,.pdf" required>
    </label>
    <button>Envoyer</button>
</form>
<ul>
    <?php foreach ($fichiers as $nom): ?>
        <li>
            <form method="post">
                <?php jeton(); ?>
                <a href="telecharger.php?nom=<?= e($nom) ?>"><?= e(substr($nom, 25)) ?></a>
                <button name="supprimer" value="<?= e($nom) ?>">Supprimer</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
</html>
