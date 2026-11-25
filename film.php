<?php
// Charge header et les données complémentaires
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/films_extras.php';

// Récupère l'identifiant du film
$idFilm = $_GET['id'] ?? 0;
if ($idFilm <= 0) {
    echo '<div class="empty-state"><p>Film introuvable.</p></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Charge les informations du film
$stmt = $pdo->prepare('SELECT * FROM films WHERE id = ?');
$stmt->execute([$idFilm]);
$film = $stmt->fetch();

if (!$film) {
    echo '<div class="empty-state"><p>Ce film n\'existe pas dans le catalogue.</p></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Prépare les données d'affichage
$titre = $film['titre'] ?? '';
$pageTitle = ($titre ?: 'Film') . ' — Cinéphile';
$extra = $infosFilms[$titre] ?? [];

$affiche = trim($infosFilms[$titre]['affiche'] ?? '');
if ($affiche === '') {
    $affiche = trim($film['image'] ?? '');
}
$resume = trim($film['description'] ?? ($extra['resume'] ?? ''));
$trailer = trim($extra['trailer'] ?? '');
$categorie = trim($film['categorie'] ?? '');
$estFamilial = $extra['tout_public'] ?? true;

// Prépare le lien de la bande-annonce
$youtubeEmbed = '';
if ($trailer !== '') {
    if (strpos($trailer, 'youtu.be/') !== false) {
        $parties = explode('youtu.be/', $trailer);
        $idYt = explode('?', $parties[1])[0];
        if ($idYt !== '') {
            $youtubeEmbed = 'https://www.youtube.com/embed/' . $idYt;
        }
    } elseif (strpos($trailer, 'watch?v=') !== false) {
        $parties = explode('watch?v=', $trailer);
        $idYt = explode('&', $parties[1])[0];
        if ($idYt !== '') {
            $youtubeEmbed = 'https://www.youtube.com/embed/' . $idYt;
        }
    }
}
?>

<p class="back-nav"><a href="index.php">&larr; Retour au catalogue</a></p>

<article class="film-detail" aria-labelledby="titre-film">
    <div>
        <?php if ($affiche !== ''): ?>
            <img class="film-detail-poster" src="<?= htmlspecialchars($affiche) ?>" alt="Affiche officielle du film <?= htmlspecialchars($titre ?: 'Film') ?>">
        <?php else: ?>
            <div class="film-poster-wrap film-detail-poster">
                <div class="film-poster-placeholder">Affiche à venir</div>
            </div>
        <?php endif; ?>
    </div>

    <div>
        <div class="film-badges">
            <?php if ($categorie !== ''): ?>
                <span class="badge-cat"><?= htmlspecialchars($categorie) ?></span>
            <?php endif; ?>

            <?php if ($estFamilial): ?>
                <span class="badge-family">Bon pour toute la famille</span>
            <?php else: ?>
                <span class="badge-cat">Public averti</span>
            <?php endif; ?>
        </div>

        <h1 id="titre-film"><?= htmlspecialchars($titre ?: 'Sans titre') ?></h1>

        <?php if (!empty($film['directeur'])): ?>
            <p class="film-meta">
                Réalisé par
                <a href="director.php?name=<?= urlencode($film['directeur']) ?>" aria-label="Voir tous les films réalisés par <?= htmlspecialchars($film['directeur']) ?>">
                    <?= htmlspecialchars($film['directeur']) ?>
                </a>
            </p>
        <?php endif; ?>

        <?php if (!empty($film['acteurs'])): ?>
            <p class="film-meta">Avec <?= htmlspecialchars($film['acteurs']) ?></p>
        <?php endif; ?>

        <?php if (isset($film['prix'])): ?>
            <span class="film-price-lg"><?= htmlspecialchars($film['prix']) ?> €</span>
        <?php endif; ?>

        <form action="panier.php" method="post">
            <input type="hidden" name="film_id" value="<?= htmlspecialchars($film['id']) ?>">
            <button type="submit" name="ajouter_panier" value="1">Ajouter au panier</button>
        </form>

        <div class="film-section-block">
            <h2>Résumé du film</h2>
            <?php if ($resume !== ''): ?>
                <p><?= nl2br(htmlspecialchars($resume)) ?></p>
            <?php else: ?>
                <p class="film-meta">Aucun résumé disponible pour ce film.</p>
            <?php endif; ?>
        </div>

        <div class="film-section-block">
            <h2>Bande-annonce (Trailer)</h2>
            <?php if ($youtubeEmbed !== ''): ?>
                <div class="film-trailer-box">
                    <iframe class="film-trailer-iframe" src="<?= htmlspecialchars($youtubeEmbed) ?>" title="Bande-annonce de <?= htmlspecialchars($titre ?: 'ce film') ?>" allowfullscreen></iframe>
                </div>
            <?php elseif ($trailer !== ''): ?>
                <div class="film-trailer-box">
                    <video class="film-trailer-video" controls aria-label="Bande-annonce de <?= htmlspecialchars($titre ?: 'ce film') ?>" src="<?= htmlspecialchars($trailer) ?>"></video>
                </div>
            <?php else: ?>
                <p class="film-meta">Bande-annonce non renseignée.</p>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php
require_once __DIR__ . '/includes/footer.php';