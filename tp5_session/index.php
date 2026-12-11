<?php
session_name('TP5MEMBRE');
require __DIR__ . '/../commun.php';

if (isset($_SESSION['membre'])) {
    aller('profil.php');
}
$erreur = '';
$identifiant = texte($_POST, 'identifiant');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../bd.php';
    $requete = $pdo->prepare('SELECT nom, identifiant, mot_de_passe FROM utilisateurs WHERE identifiant = ?');
    $requete->execute([$identifiant]);
    $membre = $requete->fetch();
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    if ($membre && is_string($motDePasse) && password_verify($motDePasse, $membre['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['membre'] = ['nom' => $membre['nom'], 'identifiant' => $membre['identifiant']];
        aller('profil.php');
    }
    $erreur = 'Identifiant ou mot de passe incorrect.';
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Connexion</title>
<h1>Connexion</h1>
<p><?= e($erreur) ?></p>
<form method="post">
    <?php jeton(); ?>
    <p><label>Identifiant <input name="identifiant" value="<?= e($identifiant) ?>" required></label></p>
    <p><label>Mot de passe <input name="mot_de_passe" type="password" required></label></p>
    <button>Se connecter</button>
</form>
</html>
