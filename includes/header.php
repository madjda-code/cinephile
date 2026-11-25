<?php
// Charge la configuration et la base de données
require_once __DIR__ . '/config.php';

// Compte le nombre d'articles dans le panier
$nbArticlesPanier = 0;
if (!empty($_SESSION['utilisateur']['id'])) {
    $stmtCount = $pdo->prepare('SELECT COALESCE(SUM(quantite), 0) FROM articles_panier WHERE utilisateur_id = ?');
    $stmtCount->execute([$_SESSION['utilisateur']['id']]);
    $nbArticlesPanier = (int) $stmtCount->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Cinéphile') ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header" role="banner">
    <div class="container header-inner">
        <a href="index.php" class="logo" aria-label="Accueil Cinéphile">Cinéphile</a>
        <nav class="nav-links" aria-label="Navigation principale">
            <a href="index.php">Catalogue</a>
            <a href="panier.php" aria-label="Panier, <?= $nbArticlesPanier ?> article(s)">Panier (<?= $nbArticlesPanier ?>)</a>
            <?php if (!empty($_SESSION['utilisateur'])): ?>
                <a href="profil.php">Profil (<?= htmlspecialchars($_SESSION['utilisateur']['pseudo']) ?>)</a>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="contenu-principal" class="container main-content" role="main">