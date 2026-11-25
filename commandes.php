<?php
// Charge header session + connexion
$pageTitle = 'Mes achats — Cinéphile';
require_once __DIR__ . '/includes/header.php';

$utilisateurConnecte = $_SESSION['utilisateur'] ?? null;
$achatConfirme = isset($_GET['achat']) && $_GET['achat'] === 'ok';
?>

<h1>Mes achats</h1>

<?php if (!$utilisateurConnecte): ?>
    <p>Connectez-vous pour consulter l'historique de vos achats.</p>
    <p><a href="login.php">Se connecter</a></p>
<?php else: ?>
    <?php if ($achatConfirme): ?>
        <div class="alert-success">Votre commande a bien été enregistrée.</div>
    <?php endif; ?>

    <?php
    $stmt = $pdo->prepare(
        'SELECT a.id, a.film_id, a.prix_paye, a.achete_le, f.titre
         FROM achats a
         LEFT JOIN films f ON f.id = a.film_id
         WHERE a.utilisateur_id = ?
         ORDER BY a.id DESC'
    );
    $stmt->execute([$utilisateurConnecte['id']]);
    $achats = $stmt->fetchAll();
    ?>

    <?php if (empty($achats)): ?>
        <p>Vous n'avez encore effectué aucun achat.</p>
        <p><a href="index.php">Parcourir le catalogue</a></p>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Film</th>
                    <th>Date</th>
                    <th>Prix payé</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($achats as $achat): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($achat['id']) ?></td>
                        <td>
                            <a href="film.php?id=<?= htmlspecialchars($achat['film_id']) ?>">
                                <?= htmlspecialchars($achat['titre'] ?? ('Film #' . $achat['film_id'])) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($achat['achete_le'] ?? '') ?></td>
                        <td><?= htmlspecialchars($achat['prix_paye']) ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';