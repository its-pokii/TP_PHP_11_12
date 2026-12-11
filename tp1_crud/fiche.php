<?php
require __DIR__ . '/../commun.php';
require __DIR__ . '/../bd.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$nom = $email = $filiere = $erreur = '';

if (isset($_GET['id'])) {
    $requete = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
    $requete->execute([(int) $id]);
    $etudiant = $requete->fetch();
    if (!$etudiant) {
        exit('Étudiant introuvable.');
    }
    $nom = $etudiant['nom'];
    $email = $etudiant['email'];
    $filiere = $etudiant['filiere'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = texte($_POST, 'nom');
    $email = texte($_POST, 'email');
    $filiere = texte($_POST, 'filiere');
    if ($nom === '' || mb_strlen($nom) > 100 || $filiere === '' || mb_strlen($filiere) > 80) {
        $erreur = 'Vérifiez le nom et la filière.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erreur = 'E-mail invalide.';
    } else {
        try {
            if ($id) {
                $requete = $pdo->prepare('UPDATE etudiants SET nom = ?, email = ?, filiere = ? WHERE id = ?');
                $requete->execute([$nom, $email, $filiere, $id]);
                aller('index.php');
            }
            $requete = $pdo->prepare('INSERT INTO etudiants (nom, email, filiere) VALUES (?, ?, ?)');
            $requete->execute([$nom, $email, $filiere]);
            aller('index.php?ajout=1');
        } catch (PDOException $exception) {
            $erreur = $exception->getCode() === '23000' ? 'E-mail déjà utilisé.' : 'Enregistrement impossible.';
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Fiche étudiant</title>
<h1><?= $id ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?></h1>
<p><?= e($erreur) ?></p>
<form method="post">
    <?php jeton(); ?>
    <p><label>Nom <input name="nom" value="<?= e($nom) ?>" maxlength="100" required></label></p>
    <p><label>E-mail <input type="email" name="email" value="<?= e($email) ?>" maxlength="150" required></label></p>
    <p><label>Filière <input name="filiere" value="<?= e($filiere) ?>" maxlength="80" required></label></p>
    <button>Enregistrer</button> <a href="index.php">Annuler</a>
</form>
</html>
