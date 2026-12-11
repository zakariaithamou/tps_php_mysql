<?php
require_once 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE nom LIKE :kw OR prenom LIKE :kw OR filiere LIKE :kw ORDER BY id DESC");
    $stmt->execute(['kw' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM etudiants ORDER BY id DESC");
}
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 1 - CRUD PHP & MySQL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Gestion des Étudiants </h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert">
            <?php
            if ($_GET['msg'] === 'added') echo "Étudiant ajouté avec succès !";
            if ($_GET['msg'] === 'updated') echo "Étudiant modifié avec succès !";
            if ($_GET['msg'] === 'deleted') echo "Étudiant supprimé avec succès !";
            ?>
        </div>
    <?php endif; ?>

    <div class="toolbar">
       <a href="actions/create.php" class="btn btn-primary">+ Ajouter un étudiant</a>
        <form method="get" action="index.php" class="search-form">
            <input type="text" name="search" placeholder="Rechercher nom, filière..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn">Rechercher</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn">Réinitialiser</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($etudiants) > 0): ?>
                <?php foreach ($etudiants as $etd): ?>
                    <tr>
                        <td><?= $etd['id'] ?></td>
                        <td><?= htmlspecialchars($etd['nom']) ?></td>
                        <td><?= htmlspecialchars($etd['prenom']) ?></td>
                        <td><?= htmlspecialchars($etd['email']) ?></td>
                        <td><?= htmlspecialchars($etd['filiere']) ?></td>
                        <td>
                            <a href="actions/edit.php?id=<?= $etd['id'] ?>" class="btn btn-edit">Modifier</a>
                            <form method="post" action="actions/delete.php" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                                <input type="hidden" name="id" value="<?= $etd['id'] ?>">
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">Aucun enregistrement trouvé.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>