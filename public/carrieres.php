<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$root = dirname(__DIR__);
require_once $root . '/app/Data/PaficData.php';
require_once $root . '/app/Config/Database.php';
require_once $root . '/app/Repositories/OffreRepository.php';

$navigation = \App\Data\PaficData::getNavigation();

if (empty($_SESSION['csrf_carrieres'])) {
    $_SESSION['csrf_carrieres'] = bin2hex(random_bytes(32));
}

$alerts = [];
$offres = [];
$repo   = null;

// 1. Connexion MySQL et récupération des offres ouvertes
try {
    $repo   = new \App\Repositories\OffreRepository();
    $offres = $repo->getAll(true);
} catch (\Throwable $e) {
    $alerts[] = [
        'type'    => 'danger',
        'message' => 'Impossible de charger les offres : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),
    ];
}

// 2. Traitement du formulaire de candidature (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $repo !== null) {
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_carrieres'], $token)) {
        $alerts[] = ['type' => 'danger', 'message' => 'Jeton de sécurité invalide. Veuillez recharger la page.'];
    } else {
        $offreIdRaw = (string) ($_POST['offre_id'] ?? '');
        $offreId    = ($offreIdRaw !== '' && ctype_digit($offreIdRaw)) ? (int) $offreIdRaw : null;
        $refLabel   = 'Candidature spontanée';

        if ($offreId !== null) {
            foreach ($offres as $o) {
                if ((int) ($o['id'] ?? 0) === $offreId) {
                    $refLabel = ($o['reference'] ?? '') . ' — ' . ($o['titre'] ?? '');
                    break;
                }
            }
        }

        $nom       = trim((string) ($_POST['nom'] ?? ''));
        $email     = filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $telephone = trim((string) ($_POST['telephone'] ?? ''));
        $message   = trim((string) ($_POST['message'] ?? ''));

        if ($nom === '' || !$email || $telephone === '') {
            $alerts[] = ['type' => 'danger', 'message' => 'Veuillez renseigner votre nom, un e-mail valide et votre téléphone.'];
        } else {
            $cvFilename = null;
            $uploadOk   = true;

            if (!empty($_FILES['cv']['name'])) {
                $fileError = (int) ($_FILES['cv']['error'] ?? UPLOAD_ERR_NO_FILE);
                $fileSize  = (int) ($_FILES['cv']['size'] ?? 0);
                $tmpName   = (string) ($_FILES['cv']['tmp_name'] ?? '');
                $ext       = strtolower(pathinfo((string) $_FILES['cv']['name'], PATHINFO_EXTENSION));
                $allowed   = ['pdf', 'doc', 'docx'];

                if ($fileError !== UPLOAD_ERR_OK || !in_array($ext, $allowed, true) || $fileSize > 5 * 1024 * 1024) {
                    $uploadOk = false;
                    $alerts[] = ['type' => 'danger', 'message' => 'CV invalide : formats acceptés PDF, DOC, DOCX (max 5 Mo).'];
                } else {
                    $cvDir = $root . '/storage/candidatures';
                    if (!is_dir($cvDir) && !mkdir($cvDir, 0775, true) && !is_dir($cvDir)) {
                        $uploadOk = false;
                        $alerts[] = ['type' => 'danger', 'message' => 'Impossible de créer le dossier de stockage des CV.'];
                    } else {
                        $safeName = date('Ymd_His') . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $nom) . '.' . $ext;
                        if (move_uploaded_file($tmpName, $cvDir . '/' . $safeName)) {
                            $cvFilename = $safeName;
                        } else {
                            $uploadOk = false;
                            $alerts[] = ['type' => 'danger', 'message' => 'Erreur lors de l’enregistrement du CV sur le serveur.'];
                        }
                    }
                }
            }

            if ($uploadOk) {
                try {
                    $repo->saveCandidature([
                        'offre_id'        => $offreId,
                        'reference_offre' => $refLabel,
                        'nom'             => $nom,
                        'email'           => (string) $email,
                        'telephone'       => $telephone,
                        'cv_fichier'      => $cvFilename,
                        'message'         => $message !== '' ? $message : null,
                    ]);

                    $alerts[] = [
                        'type'    => 'success',
                        'message' => 'Votre candidature pour « ' . htmlspecialchars($refLabel, ENT_QUOTES, 'UTF-8') . ' » a bien été enregistrée. Merci !',
                    ];
                } catch (\Throwable $e) {
                    $alerts[] = [
                        'type'    => 'danger',
                        'message' => 'Erreur lors de la sauvegarde : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),
                    ];
                }
            }
        }
    }
}

$departements = array_values(array_unique(array_map(
    static fn(array $o): string => (string) ($o['departement'] ?? 'Général'),
    $offres
)));

$offresJson = json_encode($offres, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?: '[]';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrières &amp; Appels à candidatures — PAFIC SARL</title>
    <script>
        try {
            if (localStorage.getItem('pafic_theme_mode') === 'dark') {
                document.documentElement.classList.add('pafic-dark');
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
        } catch (e) {}
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/pafic.css" rel="stylesheet">
</head>
<body>
<?php require $root . '/templates/partials/preloader.php'; ?>
<?php require $root . '/templates/partials/navbar.php'; ?>

<main class="pafic-page-transition">
    <section class="py-5 text-white" style="background: linear-gradient(135deg, #071e49 0%, #0b2d6b 100%);">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="pafic-badge-rouge mb-3">Recrutement PAFIC SARL</span>
                    <h1 class="display-5 fw-bold mb-2">Carrières &amp; Appels à candidatures</h1>
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.9);">
                        Découvrez nos postes ouverts et rejoignez nos équipes.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="#candidature-form-section" class="btn btn-outline-light">
                        Candidature spontanée
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php foreach ($alerts as $alert): ?>
                <div class="alert alert-<?= htmlspecialchars($alert['type'], ENT_QUOTES, 'UTF-8') ?> mb-4" role="alert">
                    <?= $alert['message'] ?>
                </div>
            <?php endforeach; ?>

            <?php if (empty($offres)): ?>
                <div class="alert alert-info mb-5">
                    Aucun appel à candidatures ouvert pour le moment. Vous pouvez tout de même déposer une candidature spontanée ci-dessous.
                </div>
            <?php else: ?>
                <!-- Filtres -->
                <div class="row g-3 align-items-center mb-4">
                    <div class="col-md-6">
                        <input type="search" id="search-offre" class="form-control" placeholder="Rechercher un poste, une référence ou un site...">
                    </div>
                    <div class="col-md-6 d-flex flex-wrap gap-2 justify-content-md-end">
                        <button type="button" class="btn btn-sm btn-pafic-primary filter-dept active" data-dept="">
                            Tous (<?= count($offres) ?>)
                        </button>
                        <?php foreach ($departements as $dept): ?>
                            <button type="button" class="btn btn-sm btn-pafic-outline filter-dept" data-dept="<?= htmlspecialchars(strtolower($dept), ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($dept, ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Cartes des offres -->
                <div class="row g-4 mb-5" id="offres-grid">
                    <?php foreach ($offres as $index => $offre): ?>
                        <?php
                        $deptLower = strtolower((string) ($offre['departement'] ?? ''));
                        $searchHaystack = strtolower(implode(' ', [
                            (string) ($offre['reference'] ?? ''),
                            (string) ($offre['titre'] ?? ''),
                            (string) ($offre['departement'] ?? ''),
                            (string) ($offre['site'] ?? ''),
                            (string) ($offre['contrat'] ?? ''),
                        ]));
                        ?>
                        <div class="col-md-6 col-lg-4 offre-card-col"
                             data-dept="<?= htmlspecialchars($deptLower, ENT_QUOTES, 'UTF-8') ?>"
                             data-search="<?= htmlspecialchars($searchHaystack, ENT_QUOTES, 'UTF-8') ?>">
                            <article class="pafic-card p-4 h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <span class="badge text-bg-light border"><?= htmlspecialchars((string) ($offre['contrat'] ?? 'CDI'), ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="badge bg-success"><?= htmlspecialchars((string) ($offre['statut'] ?? 'Ouvert'), ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <div class="small text-muted mb-1"><?= htmlspecialchars((string) ($offre['reference'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                                <h2 class="h5 fw-bold mb-2" style="color: #0b2d6b;">
                                    <?= htmlspecialchars((string) ($offre['titre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </h2>
                                <p class="small text-muted mb-2">
                                    <strong>Site :</strong> <?= htmlspecialchars((string) ($offre['site'] ?? ''), ENT_QUOTES, 'UTF-8') ?><br>
                                    <strong>Clôture :</strong> <?= htmlspecialchars((string) ($offre['date_limite'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p class="small flex-grow-1 mb-3">
                                    <?= htmlspecialchars((string) ($offre['resume'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                            class="btn btn-sm btn-pafic-outline flex-grow-1 btn-detail-offre"
                                            data-index="<?= (int) $index ?>">
                                        Voir détails
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-pafic-primary btn-postuler-offre"
                                            data-id="<?= (int) ($offre['id'] ?? 0) ?>">
                                        Postuler
                                    </button>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire de candidature -->
            <div id="candidature-form-section" class="pafic-card p-4 p-md-5 pafic-section-alt">
                <h2 class="h4 fw-bold mb-2" style="color: #0b2d6b;">Déposer une candidature</h2>
                <p class="small text-muted mb-4">
                    Sélectionnez une offre ouverte ou envoyez une candidature spontanée.
                </p>

                <form method="post" enctype="multipart/form-data" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_carrieres'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold" for="cand-offre-id">Poste / Référence</label>
                        <select id="cand-offre-id" name="offre_id" class="form-select">
                            <option value="">Candidature spontanée</option>
                            <?php foreach ($offres as $offre): ?>
                                <?php $label = ($offre['reference'] ?? '') . ' — ' . ($offre['titre'] ?? ''); ?>
                                <option value="<?= (int) ($offre['id'] ?? 0) ?>">
                                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold" for="cand-nom">Nom complet *</label>
                        <input id="cand-nom" type="text" name="nom" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold" for="cand-email">Adresse e-mail *</label>
                        <input id="cand-email" type="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold" for="cand-tel">Téléphone / WhatsApp *</label>
                        <input id="cand-tel" type="tel" name="telephone" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold" for="cand-cv">CV (PDF, DOC, DOCX — max 5 Mo)</label>
                        <input id="cand-cv" type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold" for="cand-msg">Note de motivation</label>
                        <textarea id="cand-msg" name="message" rows="3" class="form-control" placeholder="Présentez brièvement votre parcours et votre disponibilité..."></textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-pafic-primary px-4">Envoyer ma candidature</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<!-- Modal Détail de l'offre -->
<div class="modal fade" id="offreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" style="background-color: #0b2d6b;">
                <div>
                    <span class="badge bg-danger mb-1" id="offre-modal-ref"></span>
                    <h2 class="modal-title h5 fw-bold mb-0" id="offre-modal-titre"></h2>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted" id="offre-modal-meta"></p>
                <p id="offre-modal-resume"></p>
                <h3 class="h6 fw-bold mt-3">Missions principales</h3>
                <ul id="offre-modal-missions" class="small"></ul>
                <h3 class="h6 fw-bold mt-3">Profil recherché</h3>
                <ul id="offre-modal-profil" class="small"></ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-pafic-outline btn-sm" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-pafic-primary btn-sm" id="offre-modal-postuler">Postuler à ce poste</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const offres = <?= $offresJson ?>;
    const modalEl = document.getElementById('offreModal');
    const candSelect = document.getElementById('cand-offre-id');
    let selectedOffreId = '';

    const selectOfferAndScroll = (offreId) => {
        if (candSelect) {
            candSelect.value = offreId ? String(offreId) : '';
        }
        document.getElementById('candidature-form-section')?.scrollIntoView({ behavior: 'smooth' });
    };

    document.querySelectorAll('.btn-detail-offre').forEach((btn) => {
        btn.addEventListener('click', () => {
            const offre = offres[Number(btn.dataset.index)];
            if (!offre || !modalEl) return;
            selectedOffreId = offre.id || '';

            document.getElementById('offre-modal-ref').textContent = offre.reference || '';
            document.getElementById('offre-modal-titre').textContent = offre.titre || '';
            document.getElementById('offre-modal-meta').textContent =
                `Département : ${offre.departement || '-'} · Site : ${offre.site || '-'} · Contrat : ${offre.contrat || '-'} · Clôture : ${offre.date_limite || '-'}`;
            document.getElementById('offre-modal-resume').textContent = offre.resume || '';

            const fillList = (id, items) => {
                const ul = document.getElementById(id);
                if (!ul) return;
                ul.innerHTML = '';
                (Array.isArray(items) ? items : []).forEach((item) => {
                    const li = document.createElement('li');
                    li.textContent = item;
                    ul.appendChild(li);
                });
            };
            fillList('offre-modal-missions', offre.missions);
            fillList('offre-modal-profil', offre.profil);

            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    });

    document.getElementById('offre-modal-postuler')?.addEventListener('click', () => {
        if (window.bootstrap && window.bootstrap.Modal && modalEl) {
            window.bootstrap.Modal.getInstance(modalEl)?.hide();
        }
        selectOfferAndScroll(selectedOffreId);
    });

    document.querySelectorAll('.btn-postuler-offre').forEach((btn) => {
        btn.addEventListener('click', () => {
            selectOfferAndScroll(btn.dataset.id || '');
        });
    });

    // Filtrage par département + recherche
    let activeDept = '';
    const searchInput = document.getElementById('search-offre');
    const cards = Array.from(document.querySelectorAll('.offre-card-col'));
    const filterBtns = Array.from(document.querySelectorAll('.filter-dept'));

    const applyFilters = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        cards.forEach((card) => {
            const deptOk = !activeDept || card.dataset.dept === activeDept;
            const textOk = !q || (card.dataset.search || '').includes(q);
            card.style.display = (deptOk && textOk) ? '' : 'none';
        });
    };

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeDept = btn.dataset.dept || '';
            filterBtns.forEach((b) => {
                b.classList.toggle('active', b === btn);
                b.classList.toggle('btn-pafic-primary', b === btn);
                b.classList.toggle('btn-pafic-outline', b !== btn);
            });
            applyFilters();
        });
    });

    searchInput?.addEventListener('input', applyFilters);
})();
</script>

<?php require $root . '/templates/partials/footer.php'; ?>