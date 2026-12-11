<?php
require_once 'auth.php';
$_SESSION['visits']++;
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <nav class="navbar">
        <span class="brand">Espace Étudiant-Session Active</span>
        <div class="nav-links">
            <a href="dashboard.php">Tableau de bord</a>
            <a href="profile.php" class="active">Mon Profil</a>
            <a href="logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <h1>Mon Profil Utilisateur</h1>
    <ul class="profile-list">
        <li><strong>Nom complet :</strong> <?= htmlspecialchars($user['nom']) ?></li>
        <li><strong>Adresse Email :</strong> <?= htmlspecialchars($user['email']) ?></li>
        <li><strong>Statut / Rôle :</strong> <?= htmlspecialchars($user['role']) ?></li>
        <li><strong>Total des pages consultées dans cette session :</strong> <?= $_SESSION['visits'] ?></li>
    </ul>
</div>
</body>
</html>