<?php
/**
* Vue principale : Page d'accueil de PAFIC SARL
* Variables attendues (fournies par public/index.php via AccueilController) :
* - array $navigation : liste des liens ['label' => ..., 'url' => ...]
* - array $secteurs   : aperçu des secteurs d'activité
* - array $unites     : aperçu des unités de production
*/
$navigation = $navigation ?? [
    ['label' => 'Accueil', 'url' => 'index.php'],
    ['label' => 'Entreprise', 'url' => 'a-propos.php'],
    ['label' => 'Secteurs', 'url' => 'secteurs.php'],
    ['label' => 'Production', 'url' => 'production.php'],
    ['label' => 'Points de vente', 'url' => 'points-de-vente.php'],
    ['label' => 'Contact', 'url' => 'contact.php'],
];

$secteurs = $secteurs ?? [];
$unites   = $unites ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/jpg" href="assets/img/logo.jpg">
        <title>PAFIC SARL</title>
        <meta name="description" content="Découvrez PAFIC SARL : vue d'ensemble de l'entreprise, secteurs d'activité, unités de production et géolocalisation des points de vente.">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="assets/css/pafic.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . '/partials/preloader.php'; ?>
        <?php require __DIR__ . '/partials/navbar.php'; ?>

        <main class="pafic-page-transition">
            <!-- Section Héros plein écran avec vidéo d'animation en arrière-plan -->
            <section id="accueil" class="pafic-video-hero">
                <video class="pafic-hero-video"
                autoplay
                muted
                loop
                playsinline
                poster="assets/img/hero-poster.jpg">
                <source src="assets/video/pafic-hero.mp4" type="video/mp4">
                Votre navigateur ne prend pas en charge la lecture vidéo HTML5.
            </video>

        <div class="pafic-hero-overlay"></div>

            <!-- Bloc central Emblème | Slogan | 3 lignes superposées -->
            <div class="container position-relative z-2 my-auto py-5">
                <div class="pafic-hero-lockup">
                    <div class="pafic-hero-emblem" aria-hidden="true">
                    <span>P</span>
                    </div>

                <div class="pafic-hero-vline" aria-hidden="true"></div>

                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4">
                        <div class="d-flex align-items-center gap-2">
                        <span class="pafic-slogan-pill">PAFIC</span>
                        <span class="pafic-slogan-word">EXCELLENCE</span>
                        </div>

                        <ul class="list-unstyled mb-0 pafic-hero-pillars">
                        <li>Pour nos équipes</li>
                        <li>Pour nos clients</li>
                        <li>Pour l'Afrique</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2">
                <a href="a-propos.php" class="btn btn-sm btn-outline-light px-3">L'entreprise</a>
                <a href="#secteurs" class="btn btn-sm btn-outline-light px-3">Nos secteurs</a>
                <a href="#production" class="btn btn-sm btn-outline-light px-3">Unités de production</a>
                <a href="points-de-vente.php" class="btn btn-sm btn-pafic-primary px-3">Localiser un point de vente</a>
                </div>
            </div>

            <!-- Bandeau inférieur centré -->
            <div class="container position-relative z-2 pb-4">
                <div class="pafic-welcome-banner mx-auto text-center">
                Bienvenue chez <strong>PAFIC SARL</strong>
                </div>
            </div>
        </section>

        <!-- Section Secteurs d'activité -->
        <section id="secteurs" class="py-5">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2 pafic-reveal">
                    <div>
                    <small class="text-uppercase fw-bold" style="color: var(--pafic-rouge);">Nos domaines d'action</small>
                    <h2 class="fw-bold mb-0" style="color: var(--pafic-bleu);">Secteurs d'activité</h2>
                    </div>
                    <a href="secteurs.php" class="btn btn-pafic-outline btn-sm">
                        Voir tous les secteurs
                    </a>
                </div>

                <?php if (!empty($secteurs)): ?>
                <div class="row g-4">
                    <?php foreach ($secteurs as $index => $secteur): ?>
                    <?php $delayClass = 'pafic-reveal-delay-' . (($index % 3) + 1); ?>
                    <div class="col-md-4 pafic-reveal <?= $delayClass ?>">
                        <div id="pafic-secteur-<?= (int) $index ?>" class="card pafic-card h-100 p-4">
                            <h3 class="h5 fw-bold" style="color: var(--pafic-bleu);">
                                <?= htmlspecialchars((string) ($secteur['titre'] ?? '')) ?>
                            </h3>
                            <p class="text-muted flex-grow-1">
                                <?= htmlspecialchars((string) ($secteur['description'] ?? '')) ?>
                            </p>
                            <a href="<?= htmlspecialchars((string) ($secteur['lien'] ?? 'secteurs.php')) ?>"
                                class="fw-semibold text-decoration-none"
                                style="color: var(--pafic-rouge);">
                                Découvrir le secteur →
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-light border pafic-reveal" role="alert">
                    Les secteurs d'activité seront bientôt affichés.
                <a href="secteurs.php" class="alert-link">Consulter la page dédiée</a>.
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Section Unités de production -->
        <section id="production" class="py-5 pafic-section-alt">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2 pafic-reveal">
                    <div>
                    <small class="text-uppercase fw-bold" style="color: var(--pafic-rouge);">Capacité industrielle</small>
                    <h2 class="fw-bold mb-0" style="color: var(--pafic-bleu);">Unités de production</h2>
                    </div>
                    <a href="production.php" class="btn btn-pafic-outline btn-sm">
                        Explorer toutes les unités
                    </a>
                </div>

                <?php if (!empty($unites)): ?>
                <div class="row g-4">
                    <?php foreach ($unites as $index => $unite): ?>
                    <?php $delayClass = 'pafic-reveal-delay-' . (($index % 3) + 1); ?>
                    <div class="col-md-4 pafic-reveal <?= $delayClass ?>">
                        <div id="pafic-unite-<?= (int) $index ?>" class="pafic-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge" style="background-color: var(--pafic-bleu);">
                                    <?= htmlspecialchars((string) ($unite['zone'] ?? 'Usine')) ?>
                                </span>
                                <span class="badge text-bg-light border text-success">
                                    <?= htmlspecialchars((string) ($unite['statut'] ?? 'Actif')) ?>
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mt-2 mb-3" style="color: var(--pafic-bleu);">
                                <?= htmlspecialchars((string) ($unite['nom'] ?? '')) ?>
                            </h3>
                            <div class="mt-auto">
                                <a href="production.php" class="fw-semibold text-decoration-none small" style="color: var(--pafic-rouge);">
                                    Voir les détails de l'unité →
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-light border pafic-reveal" role="alert">
                    Les informations sur les unités de production sont en cours de chargement.
                <a href="production.php" class="alert-link">Accéder à la page production</a>.
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Section Géolocalisation & Points de vente -->
        <section id="geolocalisation" class="py-5">
            <div class="container">
                <div class="pafic-geo-box p-4 p-md-5 shadow pafic-reveal">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                        <span class="badge bg-white text-dark mb-2">Géolocalisation &amp; Points de vente</span>
                        <h2 class="fw-bold mb-2">Trouvez nos points de vente autour de vous</h2>
                            <p class="mb-0" style="color: rgba(255, 255, 255, 0.9);">
                                Visualisez l'ensemble de nos points de vente sur la carte interactive, identifiez le plus proche de votre position et lancez votre itinéraire.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="points-de-vente.php" class="btn btn-pafic-primary btn-lg w-100 w-lg-auto">
                                Ouvrir la carte interactive
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>