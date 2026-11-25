<?php
// Charge header et les données 
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/films_extras.php';


// le nom du réalisateur
$realisateur = trim($_GET['name'] ?? '');
$pageTitle = ($realisateur ?: 'Réalisateur') . ' — Cinéphile';
$filmsRealisateur = [];


//  les films du réalisateur
if ($realisateur !== '') {
    $stmt = $pdo->prepare('SELECT * FROM films WHERE directeur = ? ORDER BY id DESC');
    $stmt->execute([$realisateur]);
    $filmsRealisateur = $stmt->fetchAll();
}
?>

<p class="back-nav"><a href="index.php">&larr; Retour au catalogue</a></p>

<section class="page-head" aria-labelledby="titre-realisateur">
    <h1 id="titre-realisateur">Films réalisés par <?= htmlspecialchars($realisateur ?: 'Inconnu') ?></h1>
    <p class="page-subtitle"><?= count($filmsRealisateur) ?> film(s) disponible(s).</p>
</section>

<?php if (empty($filmsRealisateur)): ?>
    <div class="empty-state">
        <p>Aucun film trouvé pour ce réalisateur.</p>
    </div>
<?php else: ?>
    <div class="films-grid">
        <?php foreach ($filmsRealisateur as $film): ?>
            <?php
            $titre = $film['titre'] ?? '';
            $affiche = trim($infosFilms[$titre]['affiche'] ?? '');
            if ($affiche === '') {
                $affiche = trim($film['image'] ?? '');
            }
            ?>
            <article class="film-card">
                <div>
                    <div class="film-poster-wrap">
                        <?php if ($affiche !== ''): ?>
                            <img class="film-poster" src="<?= htmlspecialchars($affiche) ?>" alt="Affiche du film <?= htmlspecialchars($titre ?: 'Sans titre') ?>">
                        <?php else: ?>
                            <div class="film-poster-placeholder">Affiche à venir</div>
                        <?php endif; ?>
                    </div>
                    <div class="film-card-body">
                        <span class="film-cat-tag"><?= htmlspecialchars($film['categorie'] ?? '') ?></span>
                        <h3><?= htmlspecialchars($titre ?: 'Sans titre') ?></h3>
                    </div>
                </div>
                <div class="film-card-footer">
                    <?php if (isset($film['prix'])): ?>
                        <span class="film-price"><?= htmlspecialchars($film['prix']) ?> €</span>
                    <?php endif; ?>
                    <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                        <a class="btn-link" href="film.php?id=<?= htmlspecialchars($film['id']) ?>" aria-label="Voir les détails de <?= htmlspecialchars($titre ?: 'ce film') ?>">Détails</a>
                        <form action="panier.php" method="post" style="margin: 0;">
                            <input type="hidden" name="film_id" value="<?= htmlspecialchars($film['id']) ?>">
                            <button type="submit" name="ajouter_panier" value="1" aria-label="Ajouter <?= htmlspecialchars($titre ?: 'ce film') ?> au panier">+ Panier</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';