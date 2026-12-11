<?php
require __DIR__ . '/../commun.php';
require __DIR__ . '/../bd.php';

if (isset($_POST['supprimer'])) {
    $requete = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
    $requete->execute([texte($_POST, 'supprimer')]);
    aller('index.php');
}

$q = texte($_GET, 'q');
$motif = '%' . $q . '%';
$requete = $pdo->prepare('SELECT * FROM etudiants WHERE nom LIKE ? OR email LIKE ? OR filiere LIKE ? ORDER BY nom');
$requete->execute([$motif, $motif, $motif]);
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Étudiants</title>
<h1>Étudiants</h1>
<?php if (isset($_GET['ajout'])): ?><p>Étudiant ajouté.</p><?php endif; ?>
<p><a href="fiche.php">Ajouter un étudiant</a></p>
<form method="get">
    <label>Recherche <input name="q" value="<?= e($q) ?>"></label>
    <button>Rechercher</button>
</form>
<table>
    <tr><th>Nom</th><th>E-mail</th><th>Filière</th><th>Actions</th></tr>
    <?php foreach ($requete as $ligne): ?>
        <tr>
            <td><?= e($ligne['nom']) ?></td>
            <td><?= e($ligne['email']) ?></td>
            <td><?= e($ligne['filiere']) ?></td>
            <td>
                <a href="fiche.php?id=<?= (int) $ligne['id'] ?>">Modifier</a>
                <form method="post" onsubmit="return confirm('Supprimer cet étudiant ?')">
                    <?php jeton(); ?>
                    <button name="supprimer" value="<?= (int) $ligne['id'] ?>">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</html>
