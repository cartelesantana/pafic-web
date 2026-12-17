<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Data/PaficData.php';
$navigation    = \App\Data\PaficData::getNavigation();
$pointsDeVente = \App\Data\PaficData::getPointsDeVente();
$usineLeboudi  = \App\Data\PaficData::getUsineLeboudi();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Points de Vente &amp; Usine Leboudi — PAFIC SARL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <link href="assets/css/pafic.css" rel="stylesheet">
    <style>
        #pafic-map {
            height: 480px;
            width: 100%;
            border-radius: 0.75rem;
            border: 2px solid rgba(11, 45, 107, 0.15);
            z-index: 1;
        }

        /* Représentation distincte pour l'usine de Leboudi (non point de vente) */
        .pafic-factory-card {
            border: 2px dashed #0b2d6b;
            border-top: 5px solid #0b2d6b;
            border-radius: 0.75rem;
            background: linear-gradient(180deg, #f5f7fb 0%, #ffffff 100%);
        }

        .pafic-factory-badge {
            background-color: #0b2d6b;
            color: #ffffff;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-weight: 700;
        }
    </style>
</head>
<body>
<?php require dirname(__DIR__) . '/templates/partials/preloader.php'; ?>
<?php require dirname(__DIR__) . '/templates/partials/navbar.php'; ?>

<main class="pafic-page-transition">
    <section class="py-5 text-white" style="background: linear-gradient(135deg, #071e49 0%, #0b2d6b 100%);">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="pafic-badge-rouge mb-3"><?= count($pointsDeVente) ?> Points de Vente · Site Industriel à Leboudi</span>
                    <h1 class="display-5 fw-bold mb-2">Points de Vente &amp; Usine de Leboudi</h1>
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.9);">
                        Localisez nos <?= count($pointsDeVente) ?> points de vente, ouvrez leur fiche photo en popup ou repérez notre usine de Leboudi (site industriel distinct).
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <button id="btn-geolocate" type="button" class="btn btn-pafic-primary btn-lg">
                        Point de vente le plus proche
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Encadré distinctif pour l'usine de Leboudi (exception : n'est pas un point de vente) -->
            <div class="pafic-factory-card p-4 mb-4 shadow-sm"
                 data-id="<?= htmlspecialchars((string) $usineLeboudi['id']) ?>"
                 data-lat="<?= (float) $usineLeboudi['lat'] ?>"
                 data-lng="<?= (float) $usineLeboudi['lng'] ?>">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="pafic-factory-badge">Usine &amp; Site Industriel — Leboudi</span>
                            <span class="badge text-bg-warning text-dark">Exception : non point de vente</span>
                        </div>
                        <h2 class="h5 fw-bold mb-1" style="color: #0b2d6b;">
                            <?= htmlspecialchars((string) $usineLeboudi['nom']) ?>
                        </h2>
                        <p class="small text-muted mb-0">
                            <?= htmlspecialchars((string) $usineLeboudi['note_exception']) ?>
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="button" class="btn btn-sm btn-pafic-outline" id="btn-open-usine-popup">
                            Photos &amp; infos usine
                        </button>
                        <button type="button" class="btn btn-sm btn-pafic-outline" id="btn-focus-usine">
                            Voir l'usine sur la carte
                        </button>
                        <a href="production.php" class="btn btn-sm btn-pafic-primary">
                            Page Production
                        </a>
                    </div>
                </div>
            </div>

            <div id="geo-status" class="alert alert-light border mb-4 d-none" role="status"></div>

            <div class="row g-4">
                <!-- Carte interactive -->
                <div class="col-lg-7">
                    <div id="pafic-map" class="shadow-sm"></div>
                    <div class="d-flex flex-wrap gap-3 small text-muted mt-2">
                        <span><strong style="color:#d62828;">●</strong> Point de vente (15 sites)</span>
                        <span><strong style="color:#0b2d6b;">■</strong> Usine PAFIC — Leboudi (site industriel distinct)</span>
                    </div>
                </div>

                <!-- Liste des 15 points de vente -->
                <div class="col-lg-5">
                    <div class="mb-3">
                        <input type="search" id="search-pdv" class="form-control" placeholder="Rechercher un point de vente (ex: Melen, Awae, Ngousso, Nkomkana...)">
                    </div>
                    <div id="pdv-list" class="d-grid gap-3" style="max-height: 440px; overflow-y: auto;">
                        <?php foreach ($pointsDeVente as $pdv): ?>
                            <div class="pafic-card p-3 pdv-item"
                                 data-id="<?= (int) $pdv['id'] ?>"
                                 data-nom="<?= htmlspecialchars((string) $pdv['nom']) ?>"
                                 data-quartier="<?= htmlspecialchars(strtolower((string) $pdv['quartier'])) ?>"
                                 data-lat="<?= (float) $pdv['lat'] ?>"
                                 data-lng="<?= (float) $pdv['lng'] ?>">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h2 class="h6 fw-bold mb-1" style="color: #0b2d6b;">
                                        <?= htmlspecialchars((string) $pdv['nom']) ?>
                                    </h2>
                                    <span class="badge text-bg-light border pdv-distance d-none"></span>
                                </div>
                                <p class="small text-muted mb-1"><?= htmlspecialchars((string) $pdv['adresse']) ?></p>
                                <p class="small mb-2"><strong>Horaires :</strong> <?= htmlspecialchars((string) $pdv['horaires']) ?></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-pafic-outline btn-open-popup"
                                            data-id="<?= (int) $pdv['id'] ?>">
                                        Photos &amp; popup
                                    </button>
                                    <button type="button" class="btn btn-sm btn-pafic-outline btn-focus-map"
                                            data-lat="<?= (float) $pdv['lat'] ?>"
                                            data-lng="<?= (float) $pdv['lng'] ?>">
                                        Centrer carte
                                    </button>
                                    <a class="btn btn-sm btn-pafic-primary"
                                       target="_blank"
                                       rel="noopener"
                                       href="https://www.google.com/maps/dir/?api=1&destination=<?= (float) $pdv['lat'] ?>,<?= (float) $pdv['lng'] ?>">
                                        Itinéraire
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal Popup : Détails & Galerie photos (Points de vente ou Usine Leboudi) -->
<div class="modal fade" id="pdvModal" tabindex="-1" aria-labelledby="pdvModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" id="pdv-modal-header" style="background-color: #0b2d6b;">
                <div>
                    <span class="badge bg-danger mb-1" id="pdv-modal-quartier"></span>
                    <h2 class="modal-title h5 fw-bold mb-0" id="pdvModalLabel"></h2>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <div id="pdv-modal-exception" class="alert alert-warning small d-none mb-3" role="alert"></div>

                <!-- Galerie d'images -->
                <div id="pdv-modal-gallery" class="row g-2 mb-4"></div>

                <!-- Informations pratiques -->
                <div class="p-3 rounded-3 mb-0" style="background-color: #f5f7fb; border-left: 4px solid #d62828;">
                    <p class="mb-1 small"><strong>Adresse :</strong> <span id="pdv-modal-adresse"></span></p>
                    <p class="mb-1 small"><strong>Horaires / Statut :</strong> <span id="pdv-modal-horaires"></span></p>
                    <p class="mb-1 small"><strong>Téléphone :</strong> <span id="pdv-modal-telephone"></span></p>
                    <p class="mb-0 small d-none" id="pdv-modal-distance-wrap">
                        <strong>Distance :</strong> <span id="pdv-modal-distance" class="fw-bold text-danger"></span>
                    </p>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-pafic-outline btn-sm" data-bs-dismiss="modal">Fermer</button>
                <a id="pdv-modal-itineraire" href="#" target="_blank" rel="noopener" class="btn btn-pafic-primary btn-sm">
                    Ouvrir l'itinéraire GPS
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(() => {
    const points = <?= json_encode($pointsDeVente, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
    const usine = <?= json_encode($usineLeboudi, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;

    const allSitesById = new Map();
    points.forEach((p) => allSitesById.set(String(p.id), p));
    if (usine && usine.id) {
        allSitesById.set(String(usine.id), usine);
    }

    const modalEl = document.getElementById('pdvModal');
    const fallbackImg = 'assets/img/hero-poster.jpg';

    const showModalElement = () => {
        if (!modalEl) return;
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            return;
        }
        modalEl.classList.add('show');
        modalEl.style.display = 'block';
        modalEl.removeAttribute('aria-hidden');
    };

    const getCardDistance = (id) => {
        const card = document.querySelector(`.pdv-item[data-id="${CSS.escape(String(id))}"]`);
        if (!card || card.dataset.distance === undefined) return null;
        const val = parseFloat(card.dataset.distance);
        return Number.isNaN(val) ? null : val;
    };

    const openSitePopup = (siteId, distanceKm = null) => {
        const site = allSitesById.get(String(siteId));
        if (!site || !modalEl) return;

        const isFactory = site.type === 'usine';
        const effectiveDist = (!isFactory && typeof distanceKm === 'number' && !Number.isNaN(distanceKm))
            ? distanceKm
            : (!isFactory ? getCardDistance(siteId) : null);

        document.getElementById('pdvModalLabel').textContent = site.nom || 'Site PAFIC SARL';
        const badgeEl = document.getElementById('pdv-modal-quartier');
        badgeEl.textContent = isFactory ? 'USINE · LEBOUDI (NON POINT DE VENTE)' : (site.quartier || 'Point de vente');
        badgeEl.className = isFactory ? 'badge text-bg-warning text-dark mb-1' : 'badge bg-danger mb-1';

        const exBox = document.getElementById('pdv-modal-exception');
        if (isFactory && site.note_exception) {
            exBox.textContent = site.note_exception;
            exBox.classList.remove('d-none');
        } else {
            exBox.classList.add('d-none');
        }

        document.getElementById('pdv-modal-adresse').textContent = site.adresse || '';
        document.getElementById('pdv-modal-horaires').textContent = site.horaires || '';
        document.getElementById('pdv-modal-telephone').textContent = site.telephone || 'Non renseigné';

        const distWrap = document.getElementById('pdv-modal-distance-wrap');
        const distSpan = document.getElementById('pdv-modal-distance');
        if (typeof effectiveDist === 'number' && !Number.isNaN(effectiveDist)) {
            distSpan.textContent = `${effectiveDist.toFixed(1)} km`;
            distWrap.classList.remove('d-none');
        } else {
            distWrap.classList.add('d-none');
        }

        const itineraireLink = document.getElementById('pdv-modal-itineraire');
        itineraireLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(site.lat)},${encodeURIComponent(site.lng)}`;

        const galleryEl = document.getElementById('pdv-modal-gallery');
        const images = Array.isArray(site.images) && site.images.length > 0 ? site.images : [fallbackImg];

        galleryEl.innerHTML = images.map((src, idx) => `
            <div class="${images.length === 1 ? 'col-12' : 'col-sm-6'}">
                <img src="${src}"
                     alt="${site.nom} - Photo ${idx + 1}"
                     class="img-fluid rounded-3 border w-100"
                     style="height: 185px; object-fit: cover;"
                     onerror="this.onerror=null;this.src='${fallbackImg}';">
            </div>
        `).join('');

        showModalElement();
    };

    document.querySelectorAll('.pdv-item').forEach((card) => {
        card.style.cursor = 'pointer';
        card.addEventListener('click', (event) => {
            if (event.target.closest('a, button')) return;
            openSitePopup(card.dataset.id);
        });
    });

    document.querySelectorAll('.btn-open-popup').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            openSitePopup(btn.dataset.id);
        });
    });

    const btnOpenUsinePopup = document.getElementById('btn-open-usine-popup');
    if (btnOpenUsinePopup && usine) {
        btnOpenUsinePopup.addEventListener('click', () => openSitePopup(usine.id));
    }

    const mapEl = document.getElementById('pafic-map');
    if (mapEl && typeof L !== 'undefined') {
        const map = L.map('pafic-map').setView([3.8720, 11.5080], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        if (usine && typeof usine.lat === 'number' && typeof usine.lng === 'number') {
            const factoryMarker = L.circleMarker([usine.lat, usine.lng], {
                radius: 11,
                color: '#ffffff',
                weight: 2.5,
                fillColor: '#0b2d6b',
                fillOpacity: 1
            }).addTo(map);

            factoryMarker.bindPopup(`
                <strong>${usine.nom}</strong><br>
                <span class="badge text-bg-warning text-dark my-1">Site Industriel · Pas un point de vente</span><br>
                <small>${usine.adresse}</small><br>
                <button type="button" class="btn btn-sm btn-dark mt-2" onclick="window.__openPaficSite('${usine.id}')">
                    Photos &amp; infos usine
                </button>
            `);

            const btnFocusUsine = document.getElementById('btn-focus-usine');
            if (btnFocusUsine) {
                btnFocusUsine.addEventListener('click', () => {
                    map.setView([usine.lat, usine.lng], 15);
                    factoryMarker.openPopup();
                });
            }
        }

        points.forEach((p) => {
            const marker = L.marker([p.lat, p.lng]).addTo(map);
            marker.bindPopup(`
                <strong>${p.nom}</strong><br>
                <small>${p.adresse}</small><br>
                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="window.__openPaficSite('${p.id}')">
                    Photos &amp; popup
                </button>
            `);
        });

        window.__openPaficSite = (id) => openSitePopup(id);

        document.querySelectorAll('.btn-focus-map').forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.stopPropagation();
                map.setView([parseFloat(btn.dataset.lat), parseFloat(btn.dataset.lng)], 15);
            });
        });

        const haversineKm = (lat1, lon1, lat2, lon2) => {
            const toRad = (deg) => deg * Math.PI / 180;
            const R = 6371;
            const dLat = toRad(lat2 - lat1);
            const dLon = toRad(lon2 - lon1);
            const a = Math.sin(dLat / 2) ** 2 +
                      Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
            return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        };

        const geoBtn = document.getElementById('btn-geolocate');
        const statusBox = document.getElementById('geo-status');
        let userMarker = null;

        if (geoBtn) {
            geoBtn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    statusBox.textContent = "La géolocalisation n'est pas prise en charge par votre navigateur.";
                    statusBox.classList.remove('d-none');
                    return;
                }

                statusBox.textContent = 'Recherche du point de vente le plus proche...';
                statusBox.classList.remove('d-none');

                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const uLat = pos.coords.latitude;
                        const uLng = pos.coords.longitude;

                        if (userMarker) map.removeLayer(userMarker);
                        userMarker = L.circleMarker([uLat, uLng], {
                            radius: 9,
                            color: '#ffffff',
                            weight: 2,
                            fillColor: '#198754',
                            fillOpacity: 1
                        }).addTo(map).bindPopup('Votre position actuelle').openPopup();

                        const listContainer = document.getElementById('pdv-list');
                        const items = Array.from(document.querySelectorAll('.pdv-item'));

                        items.forEach((item) => {
                            const dist = haversineKm(uLat, uLng, parseFloat(item.dataset.lat), parseFloat(item.dataset.lng));
                            item.dataset.distance = String(dist);
                            const badge = item.querySelector('.pdv-distance');
                            if (badge) {
                                badge.textContent = `${dist.toFixed(1)} km`;
                                badge.classList.remove('d-none');
                            }
                        });

                        items.sort((a, b) => parseFloat(a.dataset.distance) - parseFloat(b.dataset.distance));
                        items.forEach((item) => listContainer.appendChild(item));

                        const nearest = items[0];
                        if (nearest) {
                            map.fitBounds([[uLat, uLng], [parseFloat(nearest.dataset.lat), parseFloat(nearest.dataset.lng)]], { padding: [50, 50] });
                            statusBox.innerHTML = `Point de vente le plus proche : <strong>${nearest.dataset.nom}</strong> (${parseFloat(nearest.dataset.distance).toFixed(1)} km) — l'usine de Leboudi est exclue du classement des points de vente.`;
                        }
                    },
                    () => {
                        statusBox.textContent = "Impossible d'accéder à votre position. Vérifiez l'autorisation de localisation dans votre navigateur.";
                    }
                );
            });
        }
    }

    const searchInput = document.getElementById('search-pdv');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            document.querySelectorAll('.pdv-item').forEach((card) => {
                const match = card.dataset.quartier.includes(term) || card.dataset.nom.toLowerCase().includes(term);
                card.style.display = match ? '' : 'none';
            });
        });
    }
})();
</script>

<?php require dirname(__DIR__) . '/templates/partials/footer.php'; ?>