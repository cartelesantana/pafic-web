<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['pafic_admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once dirname(__DIR__, 2) . '/app/Config/Database.php';
require_once dirname(__DIR__, 2) . '/app/Repositories/OffreRepository.php';

$repo = new \App\Repositories\OffreRepository();

if (empty($_SESSION['csrf_admin_offres'])) {
    $_SESSION['csrf_admin_offres'] = bin2hex(random_bytes(32));
}

$alert = null;
$editOffre = null;

if (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {
    $editOffre = $repo->findById((int) $_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['csrf_admin_offres'], $token)) {
        $alert = ['type' => 'danger', 'msg' => 'Jeton CSRF invalide.'];
    } else {
        $mode = (string) ($_POST['mode'] ?? '');

        if ($mode === 'delete' && ctype_digit((string) ($_POST['id'] ?? ''))) {
            $repo->delete((int) $_POST['id']);
            $alert = ['type' => 'success', 'msg' => 'Offre supprimée.'];
        } elseif ($mode === 'save') {
            $id         = (isset($_POST['id']) && ctype_digit((string) $_POST['id'])) ? (int) $_POST['id'] : 0;
            $reference  = trim((string) ($_POST['reference'] ?? '')) ?: ('PAFIC-REC-' . date('Ymd-His'));
            $titre      = trim((string) ($_POST['titre'] ?? ''));
            $dept       = trim((string) ($_POST['departement'] ?? 'Général'));
            $site       = trim((string) ($_POST['site'] ?? 'Usine Leboudi'));
            $contrat    = trim((string) ($_POST['contrat'] ?? 'CDI'));
            $dateLimite = trim((string) ($_POST['date_limite'] ?? date('Y-m-d', strtotime('+30 days'))));
            $statut     = ($_POST['statut'] ?? 'Ouvert') === 'Cloture' ? 'Cloture' : 'Ouvert';
            $resume     = trim((string) ($_POST['resume'] ?? ''));
            $missions   = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['missions'] ?? '')))));
            $profil     = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['profil'] ?? '')))));

            if ($titre === '' || $resume === '') {
                $alert = ['type' => 'danger', 'msg' => 'Titre et résumé obligatoires.'];
            } else {
                $payload = [
                    'reference'   => $reference,
                    'titre'       => $titre,
                    'departement' => $dept,
                    'site'        => $site,
                    'contrat'     => $contrat,
                    'date_limite' => $dateLimite,
                    'statut'      => $statut,
                    'resume'      => $resume,
                    'missions'    => $missions ?: ['Missions à préciser.'],
                    'profil'      => $profil ?: ['Profil à préciser.'],
                ];

                if ($id > 0) {
                    $repo->update($id, $payload);
                    $alert = ['type' => 'success', 'msg' => 'Offre mise à jour.'];
                    $editOffre = null;
                } else {
                    $repo->create($payload);
                    $alert = ['type' => 'success', 'msg' => 'Nouvelle offre publiée dans MySQL.'];
                }
            }
        }
    }
}

$offres       = $repo->getAll(false);
$candidatures = $repo->getCandidatures();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Offres d'emploi — PAFIC SARL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark" style="background:#071e49;">
    <div class="container">
        <span class="navbar-brand fw-bold">PAFIC SARL — Admin Recrutement</span>
        <div class="d-flex gap-2">
            <a href="../carrieres.php" class="btn btn-sm btn-outline-light">Voir page publique</a>
            <a href="logout.php" class="btn btn-sm btn-danger">Déconnexion</a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if ($alert): ?>
        <div class="alert alert-<?= htmlspecialchars($alert['type']) ?>"><?= htmlspecialchars($alert['msg']) ?></div>
    <?php endif; ?>

    <!-- Formulaire création / édition -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <h1 class="h5 fw-bold mb-3"><?= $editOffre ? 'Modifier l’offre #' . (int) $editOffre['id'] : 'Publier une nouvelle offre d’emploi' ?></h1>
        <form method="post" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_offres']) ?>">
            <input type="hidden" name="mode" value="save">
            <?php if ($editOffre): ?>
                <input type="hidden" name="id" value="<?= (int) $editOffre['id'] ?>">
            <?php endif; ?>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Référence</label>
                <input type="text" name="reference" class="form-control" value="<?= htmlspecialchars((string) ($editOffre['reference'] ?? '')) ?>" placeholder="Auto si vide">
            </div>
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Titre du poste *</label>
                <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars((string) ($editOffre['titre'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Département</label>
                <input type="text" name="departement" class="form-control" value="<?= htmlspecialchars((string) ($editOffre['departement'] ?? 'Production')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Site</label>
                <input type="text" name="site" class="form-control" value="<?= htmlspecialchars((string) ($editOffre['site'] ?? 'Usine Leboudi')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Contrat</label>
                <input type="text" name="contrat" class="form-control" value="<?= htmlspecialchars((string) ($editOffre['contrat'] ?? 'CDI')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date limite</label>
                <input type="date" name="date_limite" class="form-control" value="<?= htmlspecialchars((string) ($editOffre['date_limite'] ?? date('Y-m-d', strtotime('+30 days')))) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Statut</label>
                <select name="statut" class="form-select">
                    <option value="Ouvert" <?= (($editOffre['statut'] ?? 'Ouvert') === 'Ouvert') ? 'selected' : '' ?>>Ouvert</option>
                    <option value="Cloture" <?= (($editOffre['statut'] ?? '') === 'Cloture') ? 'selected' : '' ?>>Cloture</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Résumé *</label>
                <textarea name="resume" rows="2" class="form-control" required><?= htmlspecialchars((string) ($editOffre['resume'] ?? '')) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Missions (1 par ligne)</label>
                <textarea name="missions" rows="4" class="form-control"><?= htmlspecialchars(implode("\n", $editOffre['missions'] ?? [])) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Profil recherché (1 par ligne)</label>
                <textarea name="profil" rows="4" class="form-control"><?= htmlspecialchars(implode("\n", $editOffre['profil'] ?? [])) ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary" style="background:#d62828;border-color:#d62828;">
                    <?= $editOffre ? 'Enregistrer les modifications' : 'Publier l’offre' ?>
                </button>
                <?php if ($editOffre): ?>
                    <a href="offres.php" class="btn btn-outline-secondary">Annuler</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Liste des offres -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <h2 class="h6 fw-bold mb-3">Offres enregistrées (<?= count($offres) ?>)</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Réf.</th>
                        <th>Poste</th>
                        <th>Site</th>
                        <th>Clôture</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($offres as $offre): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $offre['reference']) ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars((string) $offre['titre']) ?></td>
                        <td><?= htmlspecialchars((string) $offre['site']) ?></td>
                        <td><?= htmlspecialchars((string) $offre['date_limite']) ?></td>
                        <td>
                            <span class="badge <?= $offre['statut'] === 'Ouvert' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= htmlspecialchars((string) $offre['statut']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="offres.php?edit=<?= (int) $offre['id'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cette offre ?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin_offres']) ?>">
                                <input type="hidden" name="mode" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $offre['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Candidatures reçues -->
    <div class="card border-0 shadow-sm p-4">
        <h2 class="h6 fw-bold mb-3">Candidatures reçues (<?= count($candidatures) ?>)</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Offre</th>
                        <th>Candidat</th>
                        <th>Contact</th>
                        <th>CV</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($candidatures as $cand): ?>
                    <tr>
                        <td class="small"><?= htmlspecialchars((string) $cand['created_at']) ?></td>
                        <td class="small"><?= htmlspecialchars((string) $cand['reference_offre']) ?></td>
                        <td class="fw-semibold small"><?= htmlspecialchars((string) $cand['nom']) ?></td>
                        <td class="small"><?= htmlspecialchars((string) $cand['email']) ?> · <?= htmlspecialchars((string) $cand['telephone']) ?></td>
                        <td class="small"><?= htmlspecialchars((string) ($cand['cv_fichier'] ?? 'Aucun')) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>