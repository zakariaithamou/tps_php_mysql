<?php
$uploadDir = __DIR__ . '/uploads/';
$uploadUrl = 'uploads/';


if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$message = '';
$status = '';


$allowedTypes = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
    'pdf'  => 'application/pdf'
];
$maxSize = 2 * 1024 * 1024; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_file'])) {
 
    $fileToDelete = basename($_POST['delete_file']);
    $fullPath = $uploadDir . $fileToDelete;

    if ($fileToDelete !== '' && is_file($fullPath)) {
        unlink($fullPath);
        header("Location: index.php?msg=deleted");
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichier'])) {
    $file = $_FILES['fichier'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $status = 'error';
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            $message = "Veuillez sélectionner un fichier avant d'envoyer.";
        } elseif ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $message = "Le fichier dépasse la taille maximale autorisée (2 Mo).";
        } else {
            $message = "Erreur lors du transfert (Code : " . $file['error'] . ").";
        }
    } elseif ($file['size'] > $maxSize) {
        $status = 'error';
        $message = "Fichier trop volumineux (" . round($file['size'] / 1048576, 2) . " Mo). Maximum : 2 Mo.";
    } else {
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

       
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!array_key_exists($ext, $allowedTypes) || $allowedTypes[$ext] !== $realMime) {
            $status = 'error';
            $message = "Format non autorisé ($realMime). Formats acceptés : JPG, PNG, WEBP, PDF.";
        } else {
            // Build a clean, unique filename to prevent overwriting
            $cleanBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
            $cleanBase = substr($cleanBase, 0, 30);
            $newFilename = $cleanBase . '_' . uniqid() . '.' . $ext;
            $destination = $uploadDir . $newFilename;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                header("Location: index.php?msg=uploaded");
                exit;
            } else {
                $status = 'error';
                $message = "Impossible de déplacer le fichier vers le dossier uploads/.";
            }
        }
    }
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'uploaded') {
        $status = 'success';
        $message = "Fichier téléversé et vérifié avec succès !";
    } elseif ($_GET['msg'] === 'deleted') {
        $status = 'success';
        $message = "Fichier supprimé du serveur.";
    }
}


$files = [];
foreach (scandir($uploadDir) as $item) {
    if ($item === '.' || $item === '..') continue;
    $path = $uploadDir . $item;
    if (is_file($path)) {
        $files[] = [
            'name' => $item,
            'ext'  => strtolower(pathinfo($item, PATHINFO_EXTENSION)),
            'size' => round(filesize($path) / 1024, 1),
            'time' => filemtime($path)
        ];
    }
}

usort($files, fn($a, $b) => $b['time'] <=> $a['time']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6-Upload de Fichiers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Téléversement Sécurisé de Fichiers</h1>

    <?php if ($message !== ''): ?>
        <div class="<?= $status === 'success' ? 'alert' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>


    <form method="post" action="index.php" enctype="multipart/form-data" class="upload-box">
        <label for="fichier">Choisir un fichier (JPG, PNG, WEBP ou PDF — Max 2 Mo) :</label>
        <input type="file" id="fichier" name="fichier" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
        <button type="submit" class="btn btn-primary">Téléverser le fichier</button>
    </form>

    <h2>Fichiers enregistrés (<?= count($files) ?>)</h2>

    <?php if (count($files) === 0): ?>
        <p class="empty-msg">Aucun fichier dans le dossier <code>uploads/</code> pour le moment.</p>
    <?php else: ?>
        <div class="gallery-grid">
            <?php foreach ($files as $f): ?>
                <div class="file-card">
                    <div class="preview">
                        <?php if (in_array($f['ext'], ['jpg', 'jpeg', 'png', 'webp'], true)): ?>
                            <img src="<?= $uploadUrl . rawurlencode($f['name']) ?>" alt="<?= htmlspecialchars($f['name']) ?>">
                        <?php else: ?>
                            <div class="pdf-badge">PDF</div>
                        <?php endif; ?>
                    </div>
                    <div class="file-info">
                        <strong title="<?= htmlspecialchars($f['name']) ?>"><?= htmlspecialchars($f['name']) ?></strong>
                        <span><?= $f['size'] ?> Ko • <?= strtoupper($f['ext']) ?></span>
                    </div>
                    <div class="file-actions">
                        <a href="<?= $uploadUrl . rawurlencode($f['name']) ?>" target="_blank" class="btn btn-view">Ouvrir</a>
                        <form method="post" action="index.php" onsubmit="return confirm('Supprimer ce fichier ?');">
                            <input type="hidden" name="delete_file" value="<?= htmlspecialchars($f['name']) ?>">
                            <button type="submit" class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>