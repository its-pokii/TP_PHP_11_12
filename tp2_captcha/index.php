<?php
require __DIR__ . '/../commun.php';

function changerCalcul()
{
    $ancien = $_SESSION['calcul'] ?? [];
    do {
        $calcul = [random_int(1, 9), random_int(1, 9)];
    } while ($calcul === $ancien);
    $_SESSION['calcul'] = $calcul;
}

$message = '';
$email = texte($_POST, 'email');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['changer'])) {
        $calcul = $_SESSION['calcul'] ?? null;
        if (!$calcul || texte($_POST, 'reponse') !== (string) array_sum($calcul)) {
            $message = 'Réponse incorrecte. Essayez le nouveau calcul.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'E-mail invalide.';
        } else {
            $message = 'Formulaire validé.';
        }
    }
    changerCalcul();
}
if (!isset($_SESSION['calcul'])) {
    changerCalcul();
}
[$a, $b] = $_SESSION['calcul'];
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>CAPTCHA</title>
<h1>CAPTCHA</h1>
<p><?= e($message) ?></p>
<form method="post">
    <?php jeton(); ?>
    <p><label>E-mail <input type="email" name="email" value="<?= e($email) ?>" required></label></p>
    <label><?= $a ?> + <?= $b ?> = <input name="reponse" inputmode="numeric" required></label>
    <button>Valider</button>
    <button name="changer" formnovalidate>Changer le calcul</button>
</form>
</html>
