# Travaux Pratiques — Développement Web Dynamique (PHP & MySQL)

Ce dépôt regroupe les 6 travaux pratiques réalisés en **PHP 8** et **MySQL (PDO)**. Chaque TP est développé dans sa propre branche dédiée afin de garder une structure modulaire et claire.

## 🗂️ Structure des Branches

| Branche             | Travail Pratique                       | Technologies / Concepts clés                                         |
| :------------------ | :------------------------------------- | :------------------------------------------------------------------- |
| `main` / `tp1-crud` | **TP 1 — CRUD Étudiants**              | PHP, MySQL (PDO), Requêtes préparées, Recherche                      |
| `tp2-captcha`       | **TP 2 — Vérification CAPTCHA**        | `$_SESSION`, Librairie GD (`imagepng`), Anti-bot                     |
| `tp3-chat`          | **TP 3 — Mini-Chat Instantané**        | PHP, MySQL (PDO), `$_SESSION`, Polling `fetch()`                     |
| `tp4-formulaire`    | **TP 4 — Validation de Formulaire**    | `preg_match()`, `filter_var()`, `password_hash()`, Sticky Form       |
| `tp5-session`       | **TP 5 — Authentification & Sessions** | `session_start()`, `password_verify()`, Routes protégées, Timeout    |
| `tp6-upload`        | **TP 6 — Upload Sécurisé & Galerie**   | `$_FILES`, `finfo_file()` (MIME), `move_uploaded_file()`, `unlink()` |

---

## 📌 Aperçu des 6 Travaux Pratiques

### TP 1 — Gestion des Étudiants (CRUD)

Application complète connectée à MySQL (`tp_php`) permettant d'ajouter, afficher, rechercher, modifier et supprimer des étudiants via PDO et des requêtes préparées.

- **Dossier :** `tp1_crud/` (`config.php`, `index.php`, `style.css`, `actions/create.php`, `actions/edit.php`, `actions/delete.php`)
![TP 1 Preview — Student list](imgs/tp1.PNG)

![TP 1 Preview — Add student](imgs/tp1.1.PNG)

![TP 1 Preview — Edit student](imgs/tp1.2.PNG)

---

### TP 2 — Formulaire avec CAPTCHA Dynamique

Génération d'images de sécurité aléatoires à 5 caractères avec bruit graphique (lignes et pixels) via la librairie GD et vérification côté serveur en session.

- **Dossier :** `tp2_captcha/` (`captcha.php`, `index.php`, `style.css`)
![TP 2 Preview — CAPTCHA form](imgs/tp2.PNG)

---

### TP 3 — Mini-Chat Instantané

Salon de discussion multi-utilisateurs avec sauvegarde du pseudo en session, enregistrement des messages en base MySQL et rafraîchissement automatique toutes les 2 secondes.

- **Dossier :** `tp3_chat/` (`config.php`, `index.php`, `messages.php`, `style.css`)
![TP 3 Preview — Mini-chat](imgs/tp3.PNG)

---

### TP 4 — Validation Avancée de Formulaire

Validation stricte côté serveur (expressions régulières pour le nom, téléphone marocain `05/06/07`, mot de passe fort, filtres email, persistance des champs et hachage).

- **Dossier :** `tp4_formulaire/` (`index.php`, `style.css`)
![TP 4 Preview — Registration form](imgs/tp4.PNG)

---

### TP 5 — Authentification & Gestion des Sessions

Système de connexion sécurisé avec protection contre la fixation de session (`session_regenerate_id`), garde d'accès (`auth.php`), expiration par inactivité et déconnexion complète.

- **Dossier :** `tp5_session/` (`auth.php`, `login.php`, `dashboard.php`, `profile.php`, `logout.php`, `style.css`)
![TP 5 Preview — Login](imgs/tp5.PNG)

![TP 5 Preview — Session dashboard](imgs/tp5.1.PNG)

![TP 5 Preview — User profile](imgs/tp5.2.PNG)

---

### TP 6 — Téléversement Sécurisé de Fichiers & Galerie

Upload de fichiers (JPG, PNG, WEBP, PDF ≤ 2 Mo) avec vérification du type MIME réel (`finfo_file`), renommage unique (`uniqid`), galerie d'aperçu et suppression sécurisée.

- **Dossier :** `tp6_upload/` (`index.php`, `style.css`, `uploads/`)
![TP 6 Preview — Secure file upload and gallery](imgs/tp6.PNG)

---

## ⚙️ Installation & Exécution Locale (XAMPP)

1. Cloner le dépôt dans le répertoire `htdocs` :
   ```bash
   git clone <URL_DE_VOTRE_REPO>
   ```
