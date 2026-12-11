<?php
require_once 'auth.php';
$_SESSION['visits']++;
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <nav class="navbar">
        <span class="brand">Espace Étudiant-Session Active</span>
        <div class="nav-links">
            <a href="dashboard.php" class="active">Tableau de bord</a>
            <a href="profile.php">Mon Profil</a>
            <a href="logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <h1>Bienvenue, <?= htmlspecialchars($user['nom']) ?> !</h1>

    <div class="info-grid">
        <div class="card">
            <h3>Rôle</h3>
            <p><?= htmlspecialchars($user['role']) ?></p>
        </div>
        <div class="card">
            <h3>Heure de connexion</h3>
            <p><?= htmlspecialchars($user['login_time']) ?></p>
        </div>
        <div class="card">
            <h3>Pages consultées</h3>
            <p><?= $_SESSION['visits'] ?> visite(s)</p>
        </div>
    </div>

</div>
</body>
</html>