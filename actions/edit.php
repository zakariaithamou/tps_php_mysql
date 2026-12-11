<?php
require_once __DIR__ . '/../config.php';

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit;
}

$id = (int) $_GET['id'];
$erreur = "";

$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
$stmt->execute(['id' => $id]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Étudiant introuvable.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $filiere = trim($_POST['filiere']);

    if (empty($nom) || empty($prenom) || empty($email) || empty($filiere)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Format d'adresse email invalide.";
    } else {
        $update = $pdo->prepare("UPDATE etudiants SET nom = :nom, prenom = :prenom, email = :email, filiere = :filiere WHERE id = :id");
        $update->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'filiere' => $filiere,
            'id' => $id
        ]);
        header("Location: ../index.php?msg=updated");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h1>Modifier l'étudiant #<?= $etudiant['id'] ?></h1>
    <?php if ($erreur): ?><div class="error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <form method="post" action="edit.php?id=<?= $id ?>" class="form-box">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>

        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>

        <label>Email :</label>
        <input type="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required>

        <label>Filière :</label>
        <select name="filiere" required>
            <?php foreach (['GIIA', 'GI', 'GTR', 'GPMC'] as $f): ?>
                <option value="<?= $f ?>" <?= $etudiant['filiere'] === $f ? 'selected' : '' ?>><?= $f ?></option>
            <?php endforeach; ?>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="../index.php" class="btn">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>