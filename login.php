<?php
session_start();


if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}


$users = [
    'zakaria@uca.ma' => [
        'nom'      => 'Zakaria Ait Hamou',
        'role'     => 'Délégué 4GIIA',
        'password' => password_hash('123456', PASSWORD_DEFAULT)
    ],
    'admin@uca.ma' => [
        'nom'      => 'Administrateur ENSA',
        'role'     => 'Administrateur',
        'password' => password_hash('admin123', PASSWORD_DEFAULT)
    ]
];

$error = '';
$email = '';

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'auth_required') $error = "Veuillez vous connecter pour accéder à cette page.";
    if ($_GET['error'] === 'timeout') $error = "Votre session a expiré par inactivité.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Veuillez remplir l'email et le mot de passe.";
    } elseif (isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
        
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'email'      => $email,
            'nom'        => $users[$email]['nom'],
            'role'       => $users[$email]['role'],
            'login_time' => date('H:i:s')
        ];
        $_SESSION['visits'] = 0;
        $_SESSION['last_activity'] = time();

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP5-Connexion </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h1>Connexion</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'logged_out'): ?>
        <div class="alert">Vous avez été déconnecté avec succès.</div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="zakaria@uca.ma" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" placeholder="••••••" required>

        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <!-- <div class="demo-accounts">
        <strong>Comptes de test :</strong><br>
        • <code>zakaria@uca.ma</code> / <code>123456</code><br>
        • <code>admin@uca.ma</code> / <code>admin123</code>
    </div> -->
</div>
</body>
</html>