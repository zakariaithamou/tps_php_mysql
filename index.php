<?php
session_start();
require_once 'config.php';

$erreur = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_chat'])) {
    $pdo->exec("TRUNCATE TABLE messages");
    header("Location: index.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_msg'])) {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');

    if ($pseudo === '' || $contenu === '') {
        $erreur = "Le pseudo et le message sont obligatoires.";
    } elseif (mb_strlen($pseudo) > 50) {
        $erreur = "Le pseudo ne doit pas dépasser 50 caractères.";
    } else {
        $_SESSION['pseudo'] = $pseudo;
        $stmt = $pdo->prepare("INSERT INTO messages (pseudo, contenu) VALUES (:pseudo, :contenu)");
        $stmt->execute([
            'pseudo' => $pseudo,
            'contenu' => $contenu
        ]);
        header("Location: index.php");
        exit;
    }
}

$savedPseudo = $_SESSION['pseudo'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini-Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="chat-header">
        <h1>Mini-Chat</h1>
        <form method="post" action="index.php" onsubmit="return confirm('Vider tout l\'historique du chat ?');">
            <button type="submit" name="clear_chat" class="btn btn-danger">Vider le chat</button>
        </form>
    </div>

    <?php if ($erreur !== ''): ?>
        <div class="error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <div id="chat-box" class="chat-box">
        <?php include 'messages.php'; ?>
    </div>

    <form method="post" action="index.php" class="chat-form">
        <input type="text" name="pseudo" placeholder="Votre pseudo" value="<?= htmlspecialchars($savedPseudo) ?>" maxlength="50" required>
        <input type="text" name="contenu" placeholder="Écrivez votre message..." autocomplete="off" required autofocus>
        <button type="submit" name="send_msg" class="btn btn-primary">Envoyer</button>
    </form>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;


    setInterval(() => {
        fetch('messages.php')
            .then(response => response.text())
            .then(html => {
                const isAtBottom = chatBox.scrollHeight - chatBox.scrollTop <= chatBox.clientHeight + 50;
                chatBox.innerHTML = html;
                if (isAtBottom) {
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            });
    }, 2000);
</script>
</body>
</html>