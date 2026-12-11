<?php
require __DIR__ . '/../commun.php';

$nom = texte($_POST, 'nom');
$email = texte($_POST, 'email');
$motDePasse = $_POST['mot_de_passe'] ?? '';
$erreurs = [];
$envoye = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($envoye) {
    if ($nom === '' || mb_strlen($nom) > 100) {
        $erreurs['nom'] = 'Nom obligatoire, 100 caractères maximum.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'E-mail invalide.';
    }
    if (!is_string($motDePasse) || mb_strlen($motDePasse) < 8
        || !preg_match('/[A-Z]/', $motDePasse) || !preg_match('/[a-z]/', $motDePasse)
        || !preg_match('/[0-9]/', $motDePasse)) {
        $erreurs['mot_de_passe'] = 'Minimum 8 caractères avec une majuscule, une minuscule et un chiffre.';
    }
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Inscription</title>
<h1>Inscription</h1>
<?php if ($envoye && !$erreurs): ?>
    <p>Fiche validée.</p>
    <p>Nom : <?= e($nom) ?></p>
    <p>E-mail : <?= e($email) ?></p>
    <a href="index.php">Nouvelle fiche</a>
<?php else: ?>
    <form method="post" novalidate>
        <?php jeton(); ?>
        <p><label>Nom <input name="nom" value="<?= e($nom) ?>" maxlength="100" required></label><br>
           <?= e($erreurs['nom'] ?? '') ?></p>
        <p><label>E-mail <input name="email" type="email" value="<?= e($email) ?>" required></label><br>
           <?= e($erreurs['email'] ?? '') ?></p>
        <p><label>Mot de passe <input name="mot_de_passe" type="password" required></label><br>
           <?= e($erreurs['mot_de_passe'] ?? '') ?></p>
        <button>Valider</button>
    </form>
<?php endif; ?>
</html>
