<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Data/PaficData.php';
$navigation = \App\Data\PaficData::getNavigation();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/jpg" href="assets/img/logo.jpg">
        <title>PAFIC SARL</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="assets/css/pafic.css" rel="stylesheet">
    </head>
    <body>
        <?php require dirname(__DIR__) . '/templates/partials/preloader.php'; ?>
        <?php require dirname(__DIR__) . '/templates/partials/navbar.php'; ?>

        <main class="pafic-page-transition">
            <section class="py-5 text-white" style="background: linear-gradient(135deg, #071e49 0%, #0b2d6b 100%);">
                <div class="container">
                <span class="pafic-badge-rouge mb-3">Présentation de l'entreprise</span>
                <h1 class="display-5 fw-bold mb-3">PAFIC SARL</h1>
                    <p class="lead mb-0" style="max-width: 720px; color: rgba(255,255,255,0.9);">
                        Acteur industriel et commercial engagé dans la transformation de qualité, l'innovation produit et la proximité avec les consommateurs.
                    </p>
                </div>
            </section>

            <section class="py-5">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-6 pafic-reveal">
                        <small class="text-uppercase fw-bold" style="color: #d62828;">Notre identité</small>
                        <h2 class="fw-bold mb-3" style="color: #0b2d6b;">Une vision intégrée de la production à la distribution</h2>
                            <p class="text-muted">
                                Implantée à Yaoundé (Leboudi), PAFIC SARL structure ses activités autour d'unités de production modernes et d'un réseau étendu de points de vente de proximité.
                            </p>
                            <p class="text-muted mb-4">
                                Notre démarche repose sur la rigueur opérationnelle, la valorisation des ressources locales et l'amélioration continue de la qualité offerte à nos clients.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                            <a href="secteurs.php" class="btn btn-pafic-primary">Découvrir nos secteurs</a>
                            <a href="points-de-vente.php" class="btn btn-pafic-outline">Nos points de vente</a>
                            </div>
                        </div>

                        <div class="col-lg-6 pafic-reveal pafic-reveal-delay-1">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="pafic-card p-4 h-100">
                                    <h3 class="h2 fw-bold mb-1" style="color: #d62828;">100%</h3>
                                    <p class="fw-semibold mb-1" style="color: #0b2d6b;">Traçabilité &amp; Qualité</p>
                                    <p class="small text-muted mb-0">Contrôle à chaque étape de transformation et de mise en boutique.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="pafic-card p-4 h-100">
                                    <h3 class="h2 fw-bold mb-1" style="color: #0b2d6b;">16+</h3>
                                    <p class="fw-semibold mb-1" style="color: #0b2d6b;">Points de vente</p>
                                    <p class="small text-muted mb-0">Présence stratégique dans les principaux quartiers de Yaoundé.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="pafic-card p-4 h-100">
                                    <h3 class="h2 fw-bold mb-1" style="color: #0b2d6b;">3</h3>
                                    <p class="fw-semibold mb-1" style="color: #0b2d6b;">Pôles majeurs</p>
                                    <p class="small text-muted mb-0">Agro-industrie, boulangerie-pâtisserie et distribution directe.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="pafic-card p-4 h-100">
                                    <h3 class="h2 fw-bold mb-1" style="color: #d62828;">7j/7</h3>
                                    <p class="fw-semibold mb-1" style="color: #0b2d6b;">Approvisionnement</p>
                                    <p class="small text-muted mb-0">Chaîne logistique dédiée pour garantir la fraîcheur quotidienne.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-5 pafic-section-alt">
                <div class="container">
                    <div class="text-center mb-5 pafic-reveal">
                    <small class="text-uppercase fw-bold" style="color: #d62828;">Nos engagements</small>
                    <h2 class="fw-bold" style="color: #0b2d6b;">Nos trois piliers d'action</h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4 pafic-reveal pafic-reveal-delay-1">
                            <div class="pafic-card p-4 h-100">
                            <h3 class="h5 fw-bold" style="color: #0b2d6b;">Pour nos équipes</h3>
                            <p class="text-muted mb-0">Un environnement de travail structuré, sécurisé et tourné vers la montée en compétences techniques.</p>
                            </div>
                        </div>
                        <div class="col-md-4 pafic-reveal pafic-reveal-delay-2">
                            <div class="pafic-card p-4 h-100">
                            <h3 class="h5 fw-bold" style="color: #0b2d6b;">Pour nos clients</h3>
                            <p class="text-muted mb-0">Des produits accessibles, sains et réguliers, disponibles au plus près des lieux de vie.</p>
                            </div>
                        </div>
                        <div class="col-md-4 pafic-reveal pafic-reveal-delay-3">
                            <div class="pafic-card p-4 h-100">
                            <h3 class="h5 fw-bold" style="color: #0b2d6b;">Pour l'Afrique</h3>
                            <p class="text-muted mb-0">La valorisation durable des matières premières agricoles locales et du savoir-faire industriel.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <?php require dirname(__DIR__) . '/templates/partials/footer.php'; ?>