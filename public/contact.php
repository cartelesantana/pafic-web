<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Data/PaficData.php';
$navigation = \App\Data\PaficData::getNavigation();

$feedback = null;
$nom = '';
$email = '';
$sujet = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom     = trim((string) ($_POST['nom'] ?? ''));
        $email   = trim((string) ($_POST['email'] ?? ''));
        $sujet   = trim((string) ($_POST['sujet'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($nom === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
                $feedback = [
                    'type' => 'danger',
                    'text' => 'Veuillez renseigner votre nom, une adresse e-mail valide et votre message.',
                ];
            } else {
                $feedback = [
                    'type' => 'success',
                    'text' => 'Votre message a bien été enregistré. L’équipe PAFIC SARL vous répondra dans les plus brefs délais.',
                ];
                $nom = $email = $sujet = $message = '';
            }
        }
        ?>
        <!DOCTYPE html>
        <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="icon" type="image/jpg" href="assets/img/logo.jpg">
            <title>Contact — PAFIC SARL</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <link href="assets/css/pafic.css" rel="stylesheet">
            </head>
            <body>
                <?php require dirname(__DIR__) . '/templates/partials/preloader.php'; ?>
                <?php require dirname(__DIR__) . '/templates/partials/navbar.php'; ?>

                <main class="pafic-page-transition">
                    <section class="py-5 text-white" style="background: linear-gradient(135deg, #071e49 0%, #0b2d6b 100%);">
                        <div class="container">
                        <span class="pafic-badge-rouge mb-3">Échanges &amp; Partenariats</span>
                        <h1 class="display-5 fw-bold mb-3">Contactez PAFIC SARL</h1>
                            <p class="lead mb-0" style="max-width: 720px; color: rgba(255,255,255,0.9);">
                                Une demande commerciale, un partenariat de distribution ou une question sur nos produits ? Écrivez-nous directement.
                            </p>
                        </div>
                    </section>

                    <section class="py-5">
                        <div class="container">
                            <div class="row g-4">
                                <div class="col-lg-5 pafic-reveal">
                                    <div class="pafic-card p-4 h-100">
                                    <h2 class="h4 fw-bold mb-3" style="color: #0b2d6b;">Direction &amp; Usine Principale</h2>
                                        <ul class="list-unstyled d-grid gap-3 text-muted mb-4">
                                            <li>
                                            <strong class="text-dark d-block">Adresse :</strong>
                                                Quartier Leboudi, Yaoundé — Cameroun
                                            </li>
                                            <li>
                                            <strong class="text-dark d-block">Téléphone :</strong>
                                                +237 6 00 00 00 00
                                            </li>
                                            <li>
                                            <strong class="text-dark d-block">E-mail :</strong>
                                                contact@pafic-sarl.cm
                                            </li>
                                            <li>
                                            <strong class="text-dark d-block">Horaires administratifs :</strong>
                                                Lundi – Vendredi : 08h00 – 17h30<br>
                                                Samedi : 08h00 – 13h00
                                            </li>
                                        </ul>
                                        <a href="points-de-vente.php" class="btn btn-pafic-outline w-100">
                                            Voir nos points de vente sur la carte
                                        </a>
                                    </div>
                                </div>

                                <div class="col-lg-7 pafic-reveal pafic-reveal-delay-1">
                                    <div class="pafic-card p-4 p-md-5">
                                    <h2 class="h4 fw-bold mb-3" style="color: #0b2d6b;">Envoyer un message</h2>

                                        <?php if ($feedback !== null): ?>
                                        <div class="alert alert-<?= htmlspecialchars($feedback['type']) ?>" role="alert">
                                            <?= htmlspecialchars($feedback['text']) ?>
                                        </div>
                                        <?php endif; ?>

                                        <form method="post" action="contact.php" novalidate>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                <label for="nom" class="form-label fw-semibold">Nom complet *</label>
                                                    <input type="text" id="nom" name="nom" class="form-control" required
                                                    value="<?= htmlspecialchars($nom) ?>">
                                                </div>
                                                <div class="col-md-6">
                                                <label for="email" class="form-label fw-semibold">Adresse e-mail *</label>
                                                    <input type="email" id="email" name="email" class="form-control" required
                                                    value="<?= htmlspecialchars($email) ?>">
                                                </div>
                                                <div class="col-12">
                                                <label for="sujet" class="form-label fw-semibold">Objet de la demande</label>
                                                    <select id="sujet" name="sujet" class="form-select">
                                                    <option value="Information générale" <?= $sujet === 'Information générale' ? 'selected' : '' ?>>Information générale</option>
                                                    <option value="Partenariat / Distribution" <?= $sujet === 'Partenariat / Distribution' ? 'selected' : '' ?>>Partenariat / Distribution</option>
                                                    <option value="Commande professionnelle" <?= $sujet === 'Commande professionnelle' ? 'selected' : '' ?>>Commande professionnelle</option>
                                                    <option value="Service client" <?= $sujet === 'Service client' ? 'selected' : '' ?>>Service client</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                <label for="message" class="form-label fw-semibold">Message *</label>
                                                <textarea id="message" name="message" rows="5" class="form-control" required><?= htmlspecialchars($message) ?></textarea>
                                                </div>
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-pafic-primary px-4 py-2">
                                                        Envoyer le message
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>

                <?php require dirname(__DIR__) . '/templates/partials/footer.php'; ?>