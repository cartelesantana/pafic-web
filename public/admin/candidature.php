<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['pafic_admin_id'])) {
    header('Location: login.php');
    exit;
}

$root = dirname(__DIR__, 2);
require_once $root . '/app/Data/PaficData.php';
require_once $root . '/app/Config/Database.php';
require_once $root . '/app/Repositories/OffreRepository.php';

$navigation = \App\Data\PaficData::getNavigation();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$candidature = null;
$error = null;

if (!$id || $id <= 0) {
    $error = 'Dossier de candidature introuvable.';
} else {
    try {
        $repo = new \App\Repositories\OffreRepository();
        $candidature = $repo->findCandidatureById($id);
        if (!$candidature) {
            $error = 'Aucune candidature trouvée pour cet identifiant.';
        }
    } catch (\Throwable $e) {
        $error = 'Erreur base de données : ' . $e->getMessage();
    }
}

$cvFile = (string) ($candidature['cv_fichier'] ?? '');
$cvExt  = strtolower(pathinfo($cvFile, PATHINFO_EXTENSION));
$cvUrl  = $candidature ? ('cv.php?id=' . (int) $candidature['id']) : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dossier candidature — Admin PAFIC SARL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/pafic.css" rel="stylesheet">
</head>
<body>
<?php require $root . '/templates/partials/navbar.php'; ?>

<main class="container py-4 py-lg-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="offres.php" class="btn btn-sm btn-outline-secondary mb-2">&larr; Retour aux offres &amp; candidatures</a>
            <h1 class="h3 fw-bold mb-0">Dossier de candidature</h1>
        </div>
        <?php if ($candidature && $cvFile !== ''): ?>
            <div class="d-flex gap-2">
                <a href="<?= htmlspecialchars($cvUrl . '&download=1', ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-pafic-primary">
                    Télécharger le CV
                </a>
                <a href="<?= htmlspecialchars($cvUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                    Plein écran
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Informations saisies par le candidat -->
            <div class="col-lg-5">
                <div class="pafic-card p-4 h-100">
                    <h2 class="h5 fw-bold mb-3">Informations du candidat</h2>
                    <dl class="row small mb-0 gy-2">
                        <dt class="col-sm-4 text-muted">Nom complet</dt>
                        <dd class="col-sm-8 fw-semibold"><?= htmlspecialchars((string) ($candidature['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>

                        <dt class="col-sm-4 text-muted">E-mail</dt>
                        <dd class="col-sm-8">
                            <a href="mailto:<?= htmlspecialchars((string) ($candidature['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars((string) ($candidature['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </dd>

                        <dt class="col-sm-4 text-muted">Téléphone</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars((string) ($candidature['telephone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>

                        <dt class="col-sm-4 text-muted">Poste visé</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars((string) ($candidature['reference_offre'] ?? $candidature['offre_titre'] ?? 'Candidature spontanée'), ENT_QUOTES, 'UTF-8') ?></dd>

                        <?php if (!empty($candidature['offre_site']) || !empty($candidature['offre_departement'])): ?>
                            <dt class="col-sm-4 text-muted">Département / Site</dt>
                            <dd class="col-sm-8">
                                <?= htmlspecialchars(trim((string) ($candidature['offre_departement'] ?? '') . ' · ' . (string) ($candidature['offre_site'] ?? ''), ' ·'), ENT_QUOTES, 'UTF-8') ?>
                            </dd>
                        <?php endif; ?>

                        <dt class="col-sm-4 text-muted">Reçue le</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars((string) ($candidature['created_at'] ?? $candidature['date_creation'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd>

                        <dt class="col-sm-4 text-muted">Fichier CV</dt>
                        <dd class="col-sm-8"><?= $cvFile !== '' ? htmlspecialchars($cvFile, ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Aucun CV joint</span>' ?></dd>
                    </dl>

                    <hr class="my-3">
                    <h3 class="h6 fw-bold mb-2">Note de motivation / Message</h3>
                    <div class="p-3 rounded bg-light small" style="white-space: pre-wrap;">
                        <?= htmlspecialchars((string) ($candidature['message'] ?? 'Aucun message fourni.'), ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            </div>

            <!-- Prévisualisation du CV -->
            <div class="col-lg-7">
                <div class="pafic-card p-3 p-md-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">Prévisualisation du CV</h2>
                        <?php if ($cvFile !== ''): ?>
                            <span class="badge text-bg-secondary text-uppercase"><?= htmlspecialchars($cvExt ?: 'fichier', ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($cvFile === ''): ?>
                        <div class="alert alert-info mb-0">Ce candidat n'a pas joint de CV.</div>
                    <?php elseif ($cvExt === 'pdf'): ?>
                        <div class="ratio ratio-4x3 border rounded overflow-hidden" style="min-height: 640px;">
                            <iframe src="<?= htmlspecialchars($cvUrl . '#toolbar=1&navpanes=0', ENT_QUOTES, 'UTF-8') ?>"
                                    title="Aperçu du CV de <?= htmlspecialchars((string) ($candidature['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"></iframe>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mb-3">
                            L'aperçu intégré n'est pas disponible pour les fichiers <strong><?= htmlspecialchars(strtoupper($cvExt), ENT_QUOTES, 'UTF-8') ?></strong>. Utilisez le bouton <strong>Télécharger le CV</strong> pour l'ouvrir dans Word ou LibreOffice.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require $root . '/templates/partials/footer.php'; ?>
