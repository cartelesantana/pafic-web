<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Data/PaficData.php';
$navigation = \App\Data\PaficData::getNavigation();
$secteurs   = \App\Data\PaficData::getSecteurs();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secteurs d'activité — PAFIC SARL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/pafic.css" rel="stylesheet">
</head>
<body>
<?php require dirname(__DIR__) . '/templates/partials/preloader.php'; ?>
<?php require dirname(__DIR__) . '/templates/partials/navbar.php'; ?>

<main class="pafic-page-transition">
    <section class="py-5 text-white" style="background: linear-gradient(135deg, #071e49 0%, #0b2d6b 100%);">
        <div class="container">
            <span class="pafic-badge-rouge mb-3">Métiers &amp; Filières</span>
            <h1 class="display-5 fw-bold mb-3">Nos Secteurs d'Activité</h1>
            <p class="lead mb-0" style="max-width: 720px; color: rgba(255,255,255,0.9);">
                Découvrez les domaines d'expertise dans lesquels PAFIC SARL déploie ses capacités industrielles et commerciales.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container d-grid gap-4">
            <?php foreach ($secteurs as $index => $secteur): ?>
                <article id="<?= htmlspecialchars((string) $secteur['id']) ?>" class="pafic-card p-4 p-md-5 pafic-reveal">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-8">
                            <span class="badge mb-2" style="background-color: #0b2d6b;">Secteur 0<?= $index + 1 ?></span>
                            <h2 class="h3 fw-bold mb-3" style="color: #0b2d6b;">
                                <?= htmlspecialchars((string) $secteur['titre']) ?>
                            </h2>
                            <p class="fw-semibold text-dark mb-2">
                                <?= htmlspecialchars((string) $secteur['resume']) ?>
                            </p>
                            <p class="text-muted mb-0">
                                <?= htmlspecialchars((string) $secteur['details']) ?>
                            </p>
                        </div>
                        <div class="col-lg-4">
                            <div class="p-3 rounded-3" style="background-color: #f5f7fb; border-left: 4px solid #d62828;">
                                <h3 class="h6 fw-bold mb-2" style="color: #0b2d6b;">Atouts clés</h3>
                                <ul class="small mb-3 ps-3">
                                    <?php foreach ($secteur['points_cles'] as $point): ?>
                                        <li class="mb-1"><?= htmlspecialchars((string) $point) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <a href="points-de-vente.php" class="btn btn-sm btn-pafic-primary w-100">
                                    Trouver un point de vente
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require dirname(__DIR__) . '/templates/partials/footer.php'; ?>