<?php
// Charge header et la connexion
$pageTitle = 'Mon profil — Cinéphile';
require_once __DIR__ . '/includes/header.php';

$utilisateurConnecte = $_SESSION['utilisateur'] ?? null;
$achatConfirme = isset($_GET['achat']) && $_GET['achat'] === 'ok';
$msgSucces = '';
$msgErreur = '';

//  changement de mot de passe
if ($utilisateurConnecte && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_mdp'])) {
    $ancienMdp = $_POST['ancien_mdp'] ?? '';
    $nouveauMdp = $_POST['nouveau_mdp'] ?? '';
    $confirmMdp = $_POST['confirm_mdp'] ?? '';

    if (strlen($nouveauMdp) < 6) {
        $msgErreur = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
    } elseif ($nouveauMdp !== $confirmMdp) {
        $msgErreur = 'La confirmation ne correspond pas au nouveau mot de passe.';
    } else {
        $stmtUser = $pdo->prepare('SELECT mot_de_passe_hash FROM utilisateurs WHERE id = ?');
        $stmtUser->execute([$utilisateurConnecte['id']]);
        $userRow = $stmtUser->fetch();

        if ($userRow && password_verify($ancienMdp, $userRow['mot_de_passe_hash'])) {
            $nouveauHash = password_hash($nouveauMdp, PASSWORD_DEFAULT);
            $stmtUpd = $pdo->prepare('UPDATE utilisateurs SET mot_de_passe_hash = ? WHERE id = ?');
            $stmtUpd->execute([$nouveauHash, $utilisateurConnecte['id']]);
            $msgSucces = 'Votre mot de passe a bien été modifié.';
        } else {
            $msgErreur = 'Ancien mot de passe incorrect.';
        }
    }
}
?>

<h1>Mon profil</h1>

<?php if (!$utilisateurConnecte): ?>
    <p>Vous devez être connecté pour accéder à votre profil.</p>
    <p><a href="login.php">Se connecter</a></p>
<?php else: ?>
    <p>Connecté en tant que <strong><?= htmlspecialchars($utilisateurConnecte['pseudo']) ?></strong> (<?= htmlspecialchars($utilisateurConnecte['email']) ?>)</p>
    <p><a class="btn-link" href="logout.php">Se déconnecter</a></p>

    <?php if ($achatConfirme): ?>
        <div class="alert-success" role="status">Votre commande a bien été enregistrée.</div>
    <?php endif; ?>

    <!-- Historique des achats -->
    <section style="margin-top: 2rem;" aria-labelledby="titre-achats">
        <h2 id="titre-achats">Mes films achetés</h2>
        <?php
        // Récupère les films achetés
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
            <p>Vous n'avez encore acheté aucun film.</p>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th scope="col">N°</th>
                        <th scope="col">Film</th>
                        <th scope="col">Date</th>
                        <th scope="col">Prix payé</th>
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
    </section>

    <!-- Formulaire de changement de mot de passe -->
    <section style="margin-top: 2rem;" aria-labelledby="titre-mdp">
        <h2 id="titre-mdp">Changer mon mot de passe</h2>

        <?php if ($msgSucces !== ''): ?>
            <div class="alert-success" role="status"><?= htmlspecialchars($msgSucces) ?></div>
        <?php endif; ?>

        <?php if ($msgErreur !== ''): ?>
            <div class="alert-error" role="alert"><?= htmlspecialchars($msgErreur) ?></div>
        <?php endif; ?>

        <form method="post" class="auth-form">
            <div>
                <label for="ancien_mdp">Ancien mot de passe</label>
                <input type="password" id="ancien_mdp" name="ancien_mdp" required>
            </div>
            <div>
                <label for="nouveau_mdp">Nouveau mot de passe (6 caractères minimum)</label>
                <input type="password" id="nouveau_mdp" name="nouveau_mdp" required>
            </div>
            <div>
                <label for="confirm_mdp">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirm_mdp" name="confirm_mdp" required>
            </div>
            <button type="submit" name="changer_mdp" value="1">Mettre à jour le mot de passe</button>
        </form>
    </section>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';