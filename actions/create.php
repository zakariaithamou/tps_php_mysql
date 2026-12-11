<?php
require_once __DIR__ . '/../config.php';
$erreur = "";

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
        $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (:nom, :prenom, :email, :filiere)");
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'filiere' => $filiere
        ]);
        header("Location: ../index.php?msg=added");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h1>Ajouter un étudiant</h1>
    <?php if ($erreur): ?><div class="error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <form method="post" action="create.php" class="form-box">
        <label>Nom :</label>
        <input type="text" name="nom" required>

        <label>Prénom :</label>
        <input type="text" name="prenom" required>

        <label>Email :</label>
        <input type="email" name="email" required>

        <label>Filière :</label>
        <select name="filiere" required>
            <option value="GIIA">IDIA</option>
            <option value="GI">GI</option>
            <option value="GTR">GTR</option>
            
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="../index.php" class="btn">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>