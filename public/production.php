<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Data/PaficData.php';
$navigation = \App\Data\PaficData::getNavigation();
$unites     = \App\Data\PaficData::getUnites();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unités de Production — PAFIC SARL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/pafic.css" rel="stylesheet">
</head>
<body>
<?php require dirname(__DIR__) . '/templates/partials/preloader.php'; ?>
<?php require dirname(__DIR__) . '/templates/partials/navbar.php'; ?>

<main class="pafic-page-transition">
    <section class="py-5 text-white" style="background: linear-gradient(135deg, #071e49 0%, #0b2d6b 100%);">
        <div class="container">
            <span class="pafic-badge-rouge mb-3">Outil Industriel</span>
            <h1 class="display-5 fw-bold mb-3">Nos Unités de Production</h1>
            <p class="lead mb-0" style="max-width: 720px; color: rgba(255,255,255,0.9);">
                Des infrastructures modernes dédiées à la transformation, au contrôle qualité et à l'approvisionnement continu de notre réseau.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <?php foreach ($unites as $index => $unite): ?>
                    <?php $delayClass = 'pafic-reveal-delay-' . (($index % 3) + 1); ?>
                    <div class="col-lg-4 pafic-reveal <?= $delayClass ?>">
                        <div class="pafic-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge" style="background-color: #0b2d6b;">
                                    <?= htmlspecialchars((string) $unite['zone']) ?>
                                </span>
                                <span class="badge text-bg-light border text-success">
                                    <?= htmlspecialchars((string) $unite['statut']) ?>
                                </span>
                            </div>
                            <h2 class="h5 fw-bold mb-2" style="color: #0b2d6b;">
                                <?= htmlspecialchars((string) $unite['nom']) ?>
                            </h2>
                            <p class="small fw-semibold mb-2" style="color: #d62828;">
                                <?= htmlspecialchars((string) $unite['capacite']) ?>
                            </p>
                            <p class="text-muted small mb-4 flex-grow-1">
                                <?= htmlspecialchars((string) $unite['description']) ?>
                            </p>
                            <a href="contact.php" class="btn btn-sm btn-pafic-outline mt-auto">
                                Demander une information technique
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require dirname(__DIR__) . '/templates/partials/footer.php'; ?>