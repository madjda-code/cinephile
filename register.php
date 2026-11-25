<?php
// Charge header 
$pageTitle = 'Inscription — Cinéphile';
require_once __DIR__ . '/includes/header.php';

$erreurs = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($pseudo === '') {
        $erreurs[] = 'Le pseudo est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse e-mail invalide.';
    }
    if (strlen($motDePasse) < 6) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    // Vérifie si l'e-mail ou le pseudo existe déjà
    if (empty($erreurs)) {
        $stmtCheck = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ? OR pseudo = ?');
        $stmtCheck->execute([$email, $pseudo]);
        if ($stmtCheck->fetch()) {
            $erreurs[] = 'Cet e-mail ou ce pseudo est déjà utilisé.';
        }
    }

    // Insère l'utilisateur avec mot de passe
    if (empty($erreurs)) {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $stmtInsert = $pdo->prepare('INSERT INTO utilisateurs (pseudo, email, mot_de_passe_hash) VALUES (?, ?, ?)');
        $stmtInsert->execute([$pseudo, $email, $hash]);

        header('Location: login.php?inscrit=1');
        exit;
    }
}
?>

<h1>Inscription</h1>

<?php if (!empty($erreurs)): ?>
    <div class="alert-error">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="auth-form">
    <div>
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>" required>
    </div>
    <div>
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
    </div>
    <div>
        <label for="mot_de_passe">Mot de passe (6 caractères minimum)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </div>
    <button type="submit">Créer mon compte</button>
</form>

<p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>

<?php
require_once __DIR__ . '/includes/footer.php';