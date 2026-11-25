<?php
// Charge config.php en amont pour  rediriger 
require_once __DIR__ . '/includes/config.php';

$erreurs = [];
$email = '';
$inscritOk = isset($_GET['inscrit']) && $_GET['inscrit'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $motDePasse === '') {
        $erreurs[] = 'Veuillez saisir un e-mail valide et votre mot de passe.';
    } else {
        $stmt = $pdo->prepare('SELECT id, pseudo, email, mot_de_passe_hash FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
            $_SESSION['utilisateur'] = [
                'id' => $utilisateur['id'],
                'pseudo' => $utilisateur['pseudo'],
                'email' => $utilisateur['email'],
            ];
            header('Location: index.php');
            exit;
        }
        $erreurs[] = 'Identifiants incorrects.';
    }
}

$pageTitle = 'Connexion — Cinéphile';
require_once __DIR__ . '/includes/header.php';
?>

<h1>Connexion</h1>

<?php if ($inscritOk): ?>
    <div class="alert-success">Compte créé avec succès. Vous pouvez maintenant vous connecter.</div>
<?php endif; ?>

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
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
    </div>
    <div>
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </div>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>

<?php
require_once __DIR__ . '/includes/footer.php';