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
$adminNom   = (string) ($_SESSION['pafic_admin_nom'] ?? 'Administrateur');

if (empty($_SESSION['csrf_admin_offres'])) {
    $_SESSION['csrf_admin_offres'] = bin2hex(random_bytes(32));
}

$alerts       = [];
$offres       = [];
$candidatures = [];
$editingOffre = null;
$repo         = null;

try {
    $repo = new \App\Repositories\OffreRepository();
} catch (\Throwable $e) {
    $alerts[] = [
        'type'    => 'danger',
        'message' => 'Connexion base de données impossible : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),
    ];
}

// Traitement des actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $repo !== null) {
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_admin_offres'], $token)) {
        $alerts[] = ['type' => 'danger', 'message' => 'Jeton CSRF invalide. Veuillez recharger la page.'];
    } else {
        $action = (string) ($_POST['action'] ?? '');

        try {
            if ($action === 'save_offre') {
                $offreId = filter_input(INPUT_POST, 'offre_id', FILTER_VALIDATE_INT) ?: 0;
                $payload = [
                    'reference'   => (string) ($_POST['reference'] ?? ''),
                    'titre'       => (string) ($_POST['titre'] ?? ''),
                    'departement' => (string) ($_POST['departement'] ?? 'Général'),
                    'site'        => (string) ($_POST['site'] ?? 'Yaoundé'),
                    'contrat'     => (string) ($_POST['contrat'] ?? 'CDI'),
                    'date_limite' => (string) ($_POST['date_limite'] ?? ''),
                    'statut'      => (string) ($_POST['statut'] ?? 'Ouvert'),
                    'resume'      => (string) ($_POST['resume'] ?? ''),
                    'missions'    => (string) ($_POST['missions_text'] ?? ''),
                    'profil'      => (string) ($_POST['profil_text'] ?? ''),
                ];

                if ($payload['reference'] === '' || $payload['titre'] === '' || $payload['resume'] === '') {
                    $alerts[] = ['type' => 'danger', 'message' => 'Référence, titre et résumé sont obligatoires.'];
                } elseif ($offreId > 0) {
                    $repo->update($offreId, $payload);
                    header('Location: offres.php?msg=updated');
                    exit;
                } else {
                    $repo->create($payload);
                    header('Location: offres.php?msg=created');
                    exit;
                }
            } elseif ($action === 'toggle_statut') {
                $offreId = (int) ($_POST['offre_id'] ?? 0);
                $statut  = (string) ($_POST['statut'] ?? 'Ouvert');
                if ($offreId > 0) {
                    $repo->updateStatut($offreId, $statut);
                    header('Location: offres.php?msg=status');
                    exit;
                }
            } elseif ($action === 'delete_offre') {
                $offreId = (int) ($_POST['offre_id'] ?? 0);
                if ($offreId > 0) {
                    $repo->delete($offreId);
                    header('Location: offres.php?msg=deleted');
                    exit;
                }
            } elseif ($action === 'delete_candidature') {
                $candId = (int) ($_POST['candidature_id'] ?? 0);
                if ($candId > 0) {
                    $cand = $repo->findCandidatureById($candId);
                    $repo->deleteCandidature($candId);

                    if ($cand && !empty($cand['cv_fichier'])) {
                        $baseDir  = realpath($root . '/storage/candidatures');
                        $safeName = basename((string) $cand['cv_fichier']);
                        $fullPath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $safeName) : false;
                        if ($baseDir && $fullPath && str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
                            @unlink($fullPath);
                        }
                    }

                    header('Location: offres.php?msg=cand_deleted');
                    exit;
                }
            }
        } catch (\Throwable $e) {
            $alerts[] = [
                'type'    => 'danger',
                'message' => 'Erreur lors de l’opération : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),
            ];
        }
    }
}

$flashMap = [
    'created'      => ['success', 'Offre d’emploi créée avec succès.'],
    'updated'      => ['success', 'Offre d’emploi mise à jour.'],
    'status'       => ['info', 'Statut de l’offre modifié.'],
    'deleted'      => ['warning', 'Offre d’emploi supprimée.'],
    'cand_deleted' => ['warning', 'Dossier de candidature supprimé.'],
];

$msgKey = (string) ($_GET['msg'] ?? '');
if (isset($flashMap[$msgKey])) {
    $alerts[] = ['type' => $flashMap[$msgKey][0], 'message' => $flashMap[$msgKey][1]];
}

if ($repo !== null) {
    try {
        $offres       = $repo->getAll(false);
        $candidatures = $repo->getCandidatures();

        $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
        if ($editId && $editId > 0) {
            $editingOffre = $repo->findById($editId);
        }
    } catch (\Throwable $e) {
        $alerts[] = [
            'type'    => 'danger',
            'message' => 'Erreur de lecture : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),
        ];
    }
}

$nbOuvertes = count(array_filter($offres, static fn(array $o): bool => ($o['statut'] ?? '') === 'Ouvert'));
$nbAvecCv   = count(array_filter($candidatures, static fn(array $c): bool => !empty($c['cv_fichier'])));
?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gestion des offres &amp; candidatures — Admin PAFIC SARL</title>
        <script>
            try {
                if (localStorage.getItem('pafic_theme_mode') === 'dark') {
                    document.documentElement.classList.add('pafic-dark');
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                }
            } catch (e) {}
        </script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="../assets/css/pafic.css" rel="stylesheet">
    </head>
<body>
<?php require $root . '/templates/partials/navbar.php'; ?>

    <main class="container py-4 py-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="pafic-badge-rouge mb-2">Espace RH &amp; Recrutement</span>
                <h1 class="h3 fw-bold mb-1">Offres d’emploi &amp; candidatures</h1>
                <p class="text-muted small mb-0">Connecté en tant que <strong><?= htmlspecialchars($adminNom, ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="../carrieres.php" class="btn btn-sm btn-outline-primary">Voir la page publique</a>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Déconnexion</a>
            </div>
        </div>

        <!-- Indicateurs rapides -->
        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="pafic-card p-3">
                    <div class="small text-muted">Offres totales</div>
                    <div class="h4 fw-bold mb-0"><?= count($offres) ?></div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="pafic-card p-3">
                    <div class="small text-muted">Offres ouvertes</div>
                    <div class="h4 fw-bold text-success mb-0"><?= $nbOuvertes ?></div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="pafic-card p-3">
                    <div class="small text-muted">Candidatures (dont <?= $nbAvecCv ?> avec CV)</div>
                    <div class="h4 fw-bold mb-0"><?= count($candidatures) ?></div>
                </div>
            </div>
        </div>

        <?php foreach ($alerts as $alert): ?>
            <div class="alert alert-<?= htmlspecialchars($alert['type'], ENT_QUOTES, 'UTF-8') ?> mb-4" role="alert">
                <?= $alert['message'] ?>
            </div>
        <?php endforeach; ?>

        <!-- Formulaire création / modification d'offre -->
        <section class="pafic-card p-4 mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">
                    <?= $editingOffre ? 'Modifier l’offre #' . (int) $editingOffre['id'] : 'Publier une nouvelle offre' ?>
                </h2>
                <?php if ($editingOffre): ?>
                    <a href="offres.php" class="btn btn-sm btn-outline-secondary">Annuler l’édition</a>
                <?php endif; ?>
            </div>

            <form method="post" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_offres'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="action" value="save_offre">
                <input type="hidden" name="offre_id" value="<?= (int) ($editingOffre['id'] ?? 0) ?>">

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Référence *</label>
                    <input type="text" name="reference" class="form-control" required
                           value="<?= htmlspecialchars((string) ($editingOffre['reference'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="PAFIC-RH-2026-01">
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Intitulé du poste *</label>
                    <input type="text" name="titre" class="form-control" required
                           value="<?= htmlspecialchars((string) ($editingOffre['titre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Contrat</label>
                    <select name="contrat" class="form-select">
                        <?php foreach (['CDI', 'CDD', 'Stage', 'Intérim', 'Consultant'] as $c): ?>
                            <option value="<?= $c ?>" <?= (($editingOffre['contrat'] ?? 'CDI') === $c) ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Statut</label>
                    <select name="statut" class="form-select">
                        <?php foreach (['Ouvert', 'Clôturé'] as $s): ?>
                            <option value="<?= $s ?>" <?= (($editingOffre['statut'] ?? 'Ouvert') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Département</label>
                    <input type="text" name="departement" class="form-control"
                           value="<?= htmlspecialchars((string) ($editingOffre['departement'] ?? 'Production'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Site / Ville</label>
                    <input type="text" name="site" class="form-control"
                           value="<?= htmlspecialchars((string) ($editingOffre['site'] ?? 'Yaoundé — Leboudi'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Date limite *</label>
                    <input type="date" name="date_limite" class="form-control" required
                           value="<?= htmlspecialchars((string) ($editingOffre['date_limite'] ?? date('Y-m-d', strtotime('+30 days'))), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Résumé *</label>
                    <textarea name="resume" rows="2" class="form-control" required><?= htmlspecialchars((string) ($editingOffre['resume'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Missions principales (1 ligne = 1 mission)</label>
                    <textarea name="missions_text" rows="4" class="form-control"><?= htmlspecialchars(implode("\n", $editingOffre['missions'] ?? []), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Profil recherché (1 ligne = 1 critère)</label>
                    <textarea name="profil_text" rows="4" class="form-control"><?= htmlspecialchars(implode("\n", $editingOffre['profil'] ?? []), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-pafic-primary px-4">
                        <?= $editingOffre ? 'Enregistrer les modifications' : 'Publier l’offre' ?>
                    </button>
                </div>
            </form>
        </section>

        <!-- Liste des offres -->
        <section class="pafic-card p-4 mb-5">
            <h2 class="h5 fw-bold mb-3">Offres publiées (<?= count($offres) ?>)</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Poste</th>
                        <th>Site</th>
                        <th>Contrat</th>
                        <th>Clôture</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($offres)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Aucune offre enregistrée.</td></tr>
                    <?php else: ?>
                        <?php foreach ($offres as $offre): ?>
                            <?php $isOpen = ($offre['statut'] ?? '') === 'Ouvert'; ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars((string) $offre['reference'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $offre['titre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $offre['site'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $offre['contrat'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $offre['date_limite'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge <?= $isOpen ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars((string) $offre['statut'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="offres.php?edit=<?= (int) $offre['id'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_offres'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action" value="toggle_statut">
                                        <input type="hidden" name="offre_id" value="<?= (int) $offre['id'] ?>">
                                        <input type="hidden" name="statut" value="<?= $isOpen ? 'Clôturé' : 'Ouvert' ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                                            <?= $isOpen ? 'Clôturer' : 'Rouvrir' ?>
                                        </button>
                                    </form>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cette offre ?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_offres'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action" value="delete_offre">
                                        <input type="hidden" name="offre_id" value="<?= (int) $offre['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Dossiers de candidatures -->
        <section class="pafic-card p-4">
            <h2 class="h5 fw-bold mb-3">Candidatures reçues (<?= count($candidatures) ?>)</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead>
                    <tr>
                        <th>Candidat</th>
                        <th>Contact</th>
                        <th>Poste / Référence</th>
                        <th>CV</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($candidatures)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucune candidature reçue.</td></tr>
                    <?php else: ?>
                        <?php foreach ($candidatures as $cand): ?>
                            <?php
                            $candId = (int) $cand['id'];
                            $hasCv  = !empty($cand['cv_fichier']);
                            $cvExt  = strtolower(pathinfo((string) ($cand['cv_fichier'] ?? ''), PATHINFO_EXTENSION));
                            ?>
                            <tr>
                                <td>
                                    <a href="candidature.php?id=<?= $candId ?>" class="fw-semibold text-decoration-none">
                                        <?= htmlspecialchars((string) $cand['nom'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars((string) $cand['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="text-muted"><?= htmlspecialchars((string) $cand['telephone'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td>
                                    <?= htmlspecialchars((string) ($cand['reference_offre'] ?: ($cand['offre_titre'] ?? 'Candidature spontanée')), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td>
                                    <?php if ($hasCv): ?>
                                        <span class="badge text-bg-light border text-uppercase"><?= htmlspecialchars($cvExt ?: 'CV', ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Aucun</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars((string) ($cand['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="candidature.php?id=<?= $candId ?>" class="btn btn-sm btn-pafic-primary">
                                        Ouvrir dossier
                                    </a>
                                    <?php if ($hasCv): ?>
                                        <a href="cv.php?id=<?= $candId ?>&amp;download=1" class="btn btn-sm btn-outline-secondary">
                                            CV
                                        </a>
                                    <?php endif; ?>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Supprimer ce dossier de candidature ?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_offres'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action" value="delete_candidature">
                                        <input type="hidden" name="candidature_id" value="<?= $candId ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

<?php require $root . '/templates/partials/footer.php'; ?>