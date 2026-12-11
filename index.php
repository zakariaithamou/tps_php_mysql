<?php
$errors = [];
$values = [
    'nom'       => '',
    'email'     => '',
    'telephone' => '',
    'genre'     => '',
    'interets'  => [],
    'cgu'       => false
];
$isValid = false;
$passwordHash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $values['nom']       = trim($_POST['nom'] ?? '');
    $values['email']     = trim($_POST['email'] ?? '');
    $values['telephone'] = trim($_POST['telephone'] ?? '');
    $password            = $_POST['password'] ?? '';
    $confirmPassword     = $_POST['confirm_password'] ?? '';
    $values['genre']     = $_POST['genre'] ?? '';
    $values['interets']  = $_POST['interets'] ?? [];
    $values['cgu']       = isset($_POST['cgu']);

    
    if ($values['nom'] === '') {
        $errors['nom'] = "Le nom complet est obligatoire.";
    } elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s\-]{2,50}$/u", $values['nom'])) {
        $errors['nom'] = "Le nom doit contenir entre 2 et 50 lettres uniquement.";
    }

    
    if ($values['email'] === '') {
        $errors['email'] = "L'adresse email est obligatoire.";
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format d'adresse email invalide (ex: nom@domaine.ma).";
    }

    
    if ($values['telephone'] === '') {
        $errors['telephone'] = "Le numéro de téléphone est obligatoire.";
    } elseif (!preg_match("/^0[5-7][0-9]{8}$/", $values['telephone'])) {
        $errors['telephone'] = "Numéro invalide : 10 chiffres commençant par 05, 06 ou 07.";
    }


    if ($password === '') {
        $errors['password'] = "Le mot de passe est obligatoire.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors['password'] = "Minimum 8 caractères avec au moins 1 majuscule, 1 minuscule et 1 chiffre.";
    }

    
    if ($confirmPassword === '') {
        $errors['confirm_password'] = "Veuillez confirmer votre mot de passe.";
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = "Les deux mots de passe ne correspondent pas.";
    }

  
    $allowedGenres = ['Homme', 'Femme'];
    if (!in_array($values['genre'], $allowedGenres, true)) {
        $errors['genre'] = "Veuillez sélectionner votre genre.";
    }

    
    $allowedInterets = ['Développement Web', 'Intelligence Artificielle', 'Cybersécurité', 'Cloud & DevOps'];
    $values['interets'] = array_intersect((array)$values['interets'], $allowedInterets);
    if (count($values['interets']) === 0) {
        $errors['interets'] = "Sélectionnez au moins un centre d'intérêt.";
    }

    
    if (!$values['cgu']) {
        $errors['cgu'] = "Vous devez accepter les conditions d'utilisation.";
    }

    
    if (empty($errors)) {
        $isValid = true;
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP4-Formulaire </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Formulaire d'Inscription</h1>

    <?php if ($isValid): ?>
        <div class="alert">
            <strong>Inscription validée avec succès !</strong> Voici le récapitulatif sécurisé :
        </div>
        <div class="summary-card">
            <p><strong>Nom complet :</strong> <?= htmlspecialchars($values['nom']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($values['email']) ?></p>
            <p><strong>Téléphone :</strong> <?= htmlspecialchars($values['telephone']) ?></p>
            <p><strong>Genre :</strong> <?= htmlspecialchars($values['genre']) ?></p>
            <p><strong>Centres d'intérêt :</strong> <?= htmlspecialchars(implode(', ', $values['interets'])) ?></p>
            <p><strong>Mot de passe (hashé) :</strong> <code><?= htmlspecialchars($passwordHash) ?></code></p>
        </div>
        <a href="index.php" class="btn btn-primary" style="display:inline-block; margin-top:15px;">Nouveau formulaire</a>

    <?php else: ?>
        <form method="post" action="index.php" novalidate class="form-box">
           
            <div class="form-group">
                <label for="nom">Nom complet :</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($values['nom']) ?>" placeholder=" Zakaria Ait Hamou">
                <?php if (isset($errors['nom'])): ?><span class="field-error"><?= $errors['nom'] ?></span><?php endif; ?>
            </div>

            
            <div class="form-group">
                <label for="email">Adresse Email :</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($values['email']) ?>" placeholder="nom@uca.ma">
                <?php if (isset($errors['email'])): ?><span class="field-error"><?= $errors['email'] ?></span><?php endif; ?>
            </div>

          
            <div class="form-group">
                <label for="telephone">Téléphone  :</label>
                <input type="text" id="telephone" name="telephone" value="<?= htmlspecialchars($values['telephone']) ?>" placeholder="0612345678" maxlength="10">
                <?php if (isset($errors['telephone'])): ?><span class="field-error"><?= $errors['telephone'] ?></span><?php endif; ?>
            </div>

            
            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" placeholder="Min 8 car., 1 Maj, 1 min, 1 chiffre">
                <?php if (isset($errors['password'])): ?><span class="field-error"><?= $errors['password'] ?></span><?php endif; ?>
            </div>

           
            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe :</label>
                <input type="password" id="confirm_password" name="confirm_password">
                <?php if (isset($errors['confirm_password'])): ?><span class="field-error"><?= $errors['confirm_password'] ?></span><?php endif; ?>
            </div>


            <div class="form-group">
                <label>Genre :</label>
                <div class="inline-options">
                    <label><input type="radio" name="genre" value="Homme" <?= $values['genre'] === 'Homme' ? 'checked' : '' ?>> Homme</label>
                    <label><input type="radio" name="genre" value="Femme" <?= $values['genre'] === 'Femme' ? 'checked' : '' ?>> Femme</label>
                </div>
                <?php if (isset($errors['genre'])): ?><span class="field-error"><?= $errors['genre'] ?></span><?php endif; ?>
            </div>

            
            <div class="form-group">
                <label>Centres d'intérêt :</label>
                <div class="checkbox-grid">
                    <?php foreach (['Développement Web', 'Intelligence Artificielle', 'Cybersécurité', 'Cloud & DevOps'] as $item): ?>
                        <label>
                            <input type="checkbox" name="interets[]" value="<?= $item ?>" <?= in_array($item, $values['interets'], true) ? 'checked' : '' ?>>
                            <?= $item ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interets'])): ?><span class="field-error"><?= $errors['interets'] ?></span><?php endif; ?>
            </div>

           
            <div class="form-group">
                <label>
                    <input type="checkbox" name="cgu" <?= $values['cgu'] ? 'checked' : '' ?>>
                    J'accepte les conditions générales d'utilisation
                </label>
                <?php if (isset($errors['cgu'])): ?><span class="field-error"><?= $errors['cgu'] ?></span><?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">S'inscrire</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>