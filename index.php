<?php
// Charge header et les données 
$pageTitle = 'Catalogue — Cinéphile';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/films_extras.php';

// Récupère le mot clé de recherche
$recherche = trim($_GET['q'] ?? '');
$filmsRecherche = [];

// Recherche les films par titre ou réalisateur
if ($recherche !== '') {
    $motif = '%' . $recherche . '%';
    $stmtSearch = $pdo->prepare('SELECT * FROM films WHERE titre LIKE ? OR directeur LIKE ? ORDER BY id DESC');
    $stmtSearch->execute([$motif, $motif]);
    $filmsRecherche = $stmtSearch->fetchAll();
}

// Récupère tous les films du catalogue
$stmt = $pdo->query('SELECT * FROM films ORDER BY id DESC');
$films = $stmt->fetchAll();

// Sépare les films par catégorie
$filmsAction = [];
$filmsDrame = [];

foreach ($films as $film) {
    $cat = strtolower(trim($film['categorie'] ?? ''));
    if ($cat === 'action') {
        $filmsAction[] = $film;
    } else {
        $filmsDrame[] = $film;
    }
}
?>

<section class="page-head" aria-labelledby="titre-catalogue">
    <h1 id="titre-catalogue">Catalogue des films</h1>
    <p class="page-subtitle">Découvrez notre sélection de films en ligne, recherchez par titre ou réalisateur et commandez vos vidéos en quelques clics.</p>

    <!-- Formulaire de recherche accessible -->
    <form method="get" action="index.php" class="search-form" role="search" aria-label="Rechercher un film" style="margin-top: 1rem; display: flex; flex-wrap: wrap; gap: 0.5rem; max-width: 560px;">
        <label for="champ-recherche" style="position: absolute; left: -9999px;">Rechercher par titre ou réalisateur</label>
        <input id="champ-recherche" type="text" name="q" placeholder="Titre ou réalisateur..." value="<?= htmlspecialchars($recherche) ?>" style="flex: 1; min-width: 200px; padding: 0.6rem;">
        <button type="submit">Rechercher</button>
        <?php if ($recherche !== ''): ?>
            <a class="btn-link" href="index.php">Effacer</a>
        <?php endif; ?>
    </form>
</section>

<?php if ($recherche !== ''): ?>
    <!-- Résultats de recherche -->
    <section class="category-section" aria-live="polite">
        <div class="category-header">
            <h2>Résultats pour « <?= htmlspecialchars($recherche) ?> »</h2>
            <span class="category-count"><?= count($filmsRecherche) ?> film(s)</span>
        </div>

        <?php if (empty($filmsRecherche)): ?>
            <div class="empty-state"><p>Aucun film ne correspond à votre recherche.</p></div>
        <?php else: ?>
            <div class="films-grid">
                <?php foreach ($filmsRecherche as $film): ?>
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
                                <?php if (!empty($film['directeur'])): ?>
                                    <p class="film-meta">
                                        <a href="director.php?name=<?= urlencode($film['directeur']) ?>">
                                            Réalisateur : <?= htmlspecialchars($film['directeur']) ?>
                                        </a>
                                    </p>
                                <?php endif; ?>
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
    </section>
<?php endif; ?>

<?php if (empty($films)): ?>
    <div class="empty-state">
        <p>Aucun film trouvé dans la base de données.</p>
    </div>
<?php else: ?>

    <!-- Catégorie Action -->
    <section class="category-section" aria-labelledby="cat-action">
        <div class="category-header">
            <h2 id="cat-action">Action</h2>
            <span class="category-count"><?= count($filmsAction) ?> film(s)</span>
        </div>

        <?php if (empty($filmsAction)): ?>
            <div class="empty-state"><p>Aucun film dans la catégorie Action pour le moment.</p></div>
        <?php else: ?>
            <div class="films-grid">
                <?php foreach ($filmsAction as $film): ?>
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
                                <span class="film-cat-tag">Action</span>
                                <h3><?= htmlspecialchars($titre ?: 'Sans titre') ?></h3>
                                <?php if (!empty($film['directeur'])): ?>
                                    <p class="film-meta">
                                        <a href="director.php?name=<?= urlencode($film['directeur']) ?>">
                                            Réalisateur : <?= htmlspecialchars($film['directeur']) ?>
                                        </a>
                                    </p>
                                <?php endif; ?>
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
    </section>

    <!-- Catégorie Drame -->
    <section class="category-section" aria-labelledby="cat-drame">
        <div class="category-header">
            <h2 id="cat-drame">Drame</h2>
            <span class="category-count"><?= count($filmsDrame) ?> film(s)</span>
        </div>

        <?php if (empty($filmsDrame)): ?>
            <div class="empty-state"><p>Aucun film dans la catégorie Drame pour le moment.</p></div>
        <?php else: ?>
            <div class="films-grid">
                <?php foreach ($filmsDrame as $film): ?>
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
                                <span class="film-cat-tag">Drame</span>
                                <h3><?= htmlspecialchars($titre ?: 'Sans titre') ?></h3>
                                <?php if (!empty($film['directeur'])): ?>
                                    <p class="film-meta">
                                        <a href="director.php?name=<?= urlencode($film['directeur']) ?>">
                                            Réalisateur : <?= htmlspecialchars($film['directeur']) ?>
                                        </a>
                                    </p>
                                <?php endif; ?>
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
    </section>

<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';