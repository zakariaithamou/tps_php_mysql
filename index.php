<?php
session_start();

$message = '';
$status = '';
$nom = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $userCaptcha = strtoupper(trim($_POST['captcha'] ?? ''));
    $sessionCaptcha = $_SESSION['captcha_code'] ?? '';

    if (empty($nom) || empty($email) || empty($userCaptcha)) {
        $status = 'error';
        $message = 'Veuillez remplir tous les champs et le code CAPTCHA.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 'error';
        $message = 'Adresse email invalide.';
    } elseif ($userCaptcha !== $sessionCaptcha || $sessionCaptcha === '') {
        $status = 'error';
        $message = 'Code CAPTCHA incorrect. Veuillez réessayer.';
    } else {
        $status = 'success';
        $message = 'Vérification réussie ! Formulaire validé pour ' . htmlspecialchars($nom) . '.';
       
        $nom = '';
        $email = '';
    }

   
    unset($_SESSION['captcha_code']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP2-Vérification CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Formulaire avec CAPTCHA</h1>

    <?php if ($message !== ''): ?>
        <div class="<?= $status === 'success' ? 'alert' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php" class="form-box">
        <label for="nom">Nom complet :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

        <label for="captcha">Code de sécurité :</label>
        <div class="captcha-row">
            <img src="captcha.php" id="captcha-img" alt="Code CAPTCHA">
            <button type="button" class="btn" onclick="document.getElementById('captcha-img').src='captcha.php?t=' + Date.now();">
                ↻ Rafraîchir
            </button>
        </div>

        <input type="text" id="captcha" name="captcha" placeholder="Entrez les 5 caractères ci-dessus" maxlength="5" autocomplete="off" required>

        <button type="submit" class="btn btn-primary">Valider l'envoi</button>
    </form>
</div>
</body>
</html>