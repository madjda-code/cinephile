<?php
// Charge la configuration avant toute sortie HTML
require_once __DIR__ . '/includes/config.php';

$utilisateurConnecte = $_SESSION['utilisateur'] ?? null;
$erreur = '';

// Ajoute un film au panier pour l'achat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_panier'])) {
    if (!$utilisateurConnecte) {
        header('Location: login.php');
        exit;
    }

    $filmId = $_POST['film_id'] ?? 0;
    if ($filmId > 0) {
        $stmtCheck = $pdo->prepare('SELECT id, quantite FROM articles_panier WHERE utilisateur_id = ? AND film_id = ?');
        $stmtCheck->execute([$utilisateurConnecte['id'], $filmId]);
        $existant = $stmtCheck->fetch();

        if ($existant) {
            $stmtUpd = $pdo->prepare('UPDATE articles_panier SET quantite = quantite + 1 WHERE id = ?');
            $stmtUpd->execute([$existant['id']]);
        } else {
            $stmtIns = $pdo->prepare('INSERT INTO articles_panier (utilisateur_id, film_id, quantite) VALUES (?, ?, 1)');
            $stmtIns->execute([$utilisateurConnecte['id'], $filmId]);
        }
    }
    header('Location: panier.php');
    exit;
}

// les actions sur le panier
if ($utilisateurConnecte && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Met à jour la quantité d'un article
    if (isset($_POST['modifier_quantite'])) {
        $articleId = $_POST['article_id'] ?? 0;
        $quantite = $_POST['quantite'] ?? 1;

        if ($articleId > 0) {
            if ($quantite <= 0) {
                $stmtDel = $pdo->prepare('DELETE FROM articles_panier WHERE id = ? AND utilisateur_id = ?');
                $stmtDel->execute([$articleId, $utilisateurConnecte['id']]);
            } else {
                $stmtUpd = $pdo->prepare('UPDATE articles_panier SET quantite = ? WHERE id = ? AND utilisateur_id = ?');
                $stmtUpd->execute([$quantite, $articleId, $utilisateurConnecte['id']]);
            }
        }
        header('Location: panier.php');
        exit;
    }

    // Supprime un article précis du panier
    if (isset($_POST['supprimer_article'])) {
        $articleId = $_POST['article_id'] ?? 0;
        if ($articleId > 0) {
            $stmtDel = $pdo->prepare('DELETE FROM articles_panier WHERE id = ? AND utilisateur_id = ?');
            $stmtDel->execute([$articleId, $utilisateurConnecte['id']]);
        }
        header('Location: panier.php');
        exit;
    }

    // Vide tout le panier
    if (isset($_POST['vider_panier'])) {
        $stmtClear = $pdo->prepare('DELETE FROM articles_panier WHERE utilisateur_id = ?');
        $stmtClear->execute([$utilisateurConnecte['id']]);
        header('Location: panier.php');
        exit;
    }

    // Valide l'achat et enregistre la commande
    if (isset($_POST['valider_achat'])) {
        $stmtItems = $pdo->prepare(
            'SELECT ap.film_id, ap.quantite, f.prix
             FROM articles_panier ap
             INNER JOIN films f ON f.id = ap.film_id
             WHERE ap.utilisateur_id = ?'
        );
        $stmtItems->execute([$utilisateurConnecte['id']]);
        $lignes = $stmtItems->fetchAll();

        if (empty($lignes)) {
            $erreur = 'Votre panier est vide.';
        } else {
            try {
                $pdo->beginTransaction();

                $stmtAchat = $pdo->prepare(
                    'INSERT INTO achats (utilisateur_id, film_id, prix_paye) VALUES (?, ?, ?)'
                );

                foreach ($lignes as $ligne) {
                    $quantite = $ligne['quantite'] > 0 ? $ligne['quantite'] : 1;
                    for ($i = 0; $i < $quantite; $i++) {
                        $stmtAchat->execute([
                            $utilisateurConnecte['id'],
                            $ligne['film_id'],
                            $ligne['prix'],
                        ]);
                    }
                }

                $stmtVider = $pdo->prepare('DELETE FROM articles_panier WHERE utilisateur_id = ?');
                $stmtVider->execute([$utilisateurConnecte['id']]);

                $pdo->commit();

                header('Location: profil.php?achat=ok');
                exit;
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $erreur = 'Impossible de valider la commande pour le moment.';
            }
        }
    }
}

$pageTitle = 'Mon panier — Cinéphile';
require_once __DIR__ . '/includes/header.php';

$articles = [];
$totalGeneral = 0;

// Récupère le contenu du panier
if ($utilisateurConnecte) {
    $stmt = $pdo->prepare(
        'SELECT ap.id AS article_id, ap.quantite, f.id AS film_id, f.titre, f.prix
         FROM articles_panier ap
         INNER JOIN films f ON f.id = ap.film_id
         WHERE ap.utilisateur_id = ?
         ORDER BY ap.id DESC'
    );
    $stmt->execute([$utilisateurConnecte['id']]);
    $articles = $stmt->fetchAll();

    foreach ($articles as $art) {
        $totalGeneral += $art['prix'] * $art['quantite'];
    }
}
?>

<h1>Mon panier</h1>

<?php if (!$utilisateurConnecte): ?>
    <p>Vous devez être connecté pour gérer votre panier.</p>
    <p><a href="login.php">Se connecter</a> ou <a href="register.php">Créer un compte</a>.</p>
<?php else: ?>
    <?php if ($erreur !== ''): ?>
        <div class="alert-error" role="alert"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <p>Votre panier est vide.</p>
        <p><a href="index.php">Découvrir le catalogue</a></p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th scope="col">Film</th>
                    <th scope="col">Prix unitaire</th>
                    <th scope="col">Quantité</th>
                    <th scope="col">Sous-total</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $art): ?>
                    <?php $sousTotal = $art['prix'] * $art['quantite']; ?>
                    <tr>
                        <td><a href="film.php?id=<?= htmlspecialchars($art['film_id']) ?>"><?= htmlspecialchars($art['titre']) ?></a></td>
                        <td><?= htmlspecialchars($art['prix']) ?> €</td>
                        <td>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="article_id" value="<?= htmlspecialchars($art['article_id']) ?>">
                                <label for="qte-<?= htmlspecialchars($art['article_id']) ?>" style="position: absolute; left: -9999px;">Quantité pour <?= htmlspecialchars($art['titre']) ?></label>
                                <input id="qte-<?= htmlspecialchars($art['article_id']) ?>" type="number" name="quantite" min="0" value="<?= htmlspecialchars($art['quantite']) ?>">
                                <button type="submit" name="modifier_quantite" value="1">Mettre à jour</button>
                            </form>
                        </td>
                        <td><?= htmlspecialchars($sousTotal) ?> €</td>
                        <td>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="article_id" value="<?= htmlspecialchars($art['article_id']) ?>">
                                <button type="submit" name="supprimer_article" value="1" aria-label="Supprimer <?= htmlspecialchars($art['titre']) ?> du panier">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="cart-total"><strong>Total :</strong> <?= htmlspecialchars($totalGeneral) ?> €</p>

        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <form method="post">
                <button type="submit" name="valider_achat" value="1">Valider l'achat</button>
            </form>
            <form method="post">
                <button type="submit" name="vider_panier" value="1">Vider le panier</button>
            </form>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';