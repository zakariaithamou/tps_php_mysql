<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM (SELECT * FROM messages ORDER BY id DESC LIMIT 30) sub ORDER BY id ASC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
$currentPseudo = $_SESSION['pseudo'] ?? '';

if (count($messages) === 0): ?>
    <p class="empty-chat">Aucun message pour le moment. Soyez le premier à écrire !</p>
<?php else:
    foreach ($messages as $msg):
        $isMe = ($currentPseudo !== '' && $msg['pseudo'] === $currentPseudo);
        $heure = date('H:i', strtotime($msg['date_envoi']));
        ?>
        <div class="msg-item <?= $isMe ? 'msg-me' : '' ?>">
            <div class="msg-header">
                <strong><?= htmlspecialchars($msg['pseudo']) ?></strong>
                <span><?= $heure ?></span>
            </div>
            <div class="msg-body"><?= nl2br(htmlspecialchars($msg['contenu'])) ?></div>
        </div>
    <?php endforeach;
endif;