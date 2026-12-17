<?php
/**
 * Pied de page commun et scripts globaux :
 * - Présentation & liens réseaux sociaux de PAFIC SARL
 * - Navigation rapide
 * - Formulaire de contact rapide
 * - Scripts globaux (Bootstrap Bundle, preloader, menu mobile, navbar auto-masquante, smooth scroll, IntersectionObserver, dark/light mode)
 */
$navigation = $navigation ?? [
    ['label' => 'Accueil', 'url' => 'index.php'],
    ['label' => 'Entreprise', 'url' => 'a-propos.php'],
    ['label' => 'Secteurs', 'url' => 'secteurs.php'],
    ['label' => 'Production', 'url' => 'production.php'],
    ['label' => 'Points de vente', 'url' => 'points-de-vente.php'],
    ['label' => 'Contact', 'url' => 'contact.php'],
];

$reseauxSociaux = $reseauxSociaux ?? [
    [
        'nom' => 'Facebook',
        'url' => 'https://www.facebook.com/',
        'svg' => '<svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg>',
    ],
    [
        'nom' => 'Instagram',
        'url' => 'https://www.instagram.com/',
        'svg' => '<svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg>',
    ],
    [
        'nom' => 'LinkedIn',
        'url' => 'https://www.linkedin.com/',
        'svg' => '<svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/></svg>',
    ],
    [
        'nom' => 'TikTok',
        'url' => 'https://www.tiktok.com/',
        'svg' => '<svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3V0Z"/></svg>',
    ],
    [
        'nom' => 'WhatsApp',
        'url' => 'https://wa.me/237600000000',
        'svg' => '<svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592z"/></svg>',
    ],
];
?>
<footer class="pafic-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <!-- Colonne 1 : Présentation + Réseaux sociaux -->
            <div class="col-lg-4">
                <h5 class="fw-bold text-white mb-2">
                    PAFIC <span style="color: #ff6b6b;">SARL</span>
                </h5>
                <p class="small mb-3 pafic-footer-text">
                    Entreprise structurée autour de la performance industrielle, de la diversité de ses secteurs d'activité et d'un réseau de 15 points de vente de proximité.
                </p>

                <h6 class="fw-bold text-white small text-uppercase mb-2" style="letter-spacing: 0.05em;">
                    Suivez-nous
                </h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php foreach ($reseauxSociaux as $reseau): ?>
                        <a href="<?= htmlspecialchars((string) $reseau['url']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?= htmlspecialchars((string) $reseau['nom']) ?> PAFIC SARL"
                           title="<?= htmlspecialchars((string) $reseau['nom']) ?>"
                           class="pafic-social-link d-inline-flex align-items-center justify-content-center rounded-circle">
                            <?= $reseau['svg'] ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <a href="points-de-vente.php" class="btn btn-sm btn-pafic-primary px-3 py-2">
                    Localiser un point de vente
                </a>
            </div>

            <!-- Colonne 2 : Navigation -->
            <div class="col-sm-5 col-lg-3">
                <h6 class="fw-bold text-white mb-3">Navigation</h6>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <?php foreach ($navigation as $item): ?>
                        <li>
                            <a href="<?= htmlspecialchars((string) ($item['url'] ?? '#')) ?>">
                                <?= htmlspecialchars((string) ($item['label'] ?? '')) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Colonne 3 : Formulaire de contact rapide -->
            <div class="col-sm-7 col-lg-5">
                <h6 class="fw-bold text-white mb-2">Contact rapide</h6>
                <p class="small mb-3 pafic-footer-text">
                    Une question ou une demande commerciale ? Écrivez directement à l'équipe PAFIC SARL.
                </p>

                <form id="footer-quick-contact" method="post" action="contact.php" class="d-grid gap-2">
                    <input type="hidden" name="sujet" value="Contact rapide (Footer)">
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <input type="text"
                                   name="nom"
                                   class="form-control form-control-sm"
                                   placeholder="Votre nom *"
                                   required>
                        </div>
                        <div class="col-sm-6">
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-sm"
                                   placeholder="Votre e-mail *"
                                   required>
                        </div>
                    </div>
                    <div>
                        <textarea name="message"
                                  rows="2"
                                  class="form-control form-control-sm"
                                  placeholder="Votre message rapide *"
                                  required></textarea>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span id="footer-contact-feedback" class="small text-warning"></span>
                        <button type="submit" class="btn btn-sm btn-pafic-primary px-3">
                            Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <hr class="border-light border-opacity-25 my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 small pafic-footer-bottom">
            <span>&copy; <?= date('Y') ?> PAFIC SARL. Tous droits réservés.</span>
            <span>Usine : Leboudi · Réseau : 15 Points de vente</span>
        </div>
    </div>
</footer>

<script>
(() => {
    const preloader = document.getElementById('pafic-preloader');

    const hidePreloader = () => {
        if (!preloader) return;
        preloader.classList.add('is-hidden');
        preloader.style.display = 'none';
    };

    // Charge Bootstrap Bundle une seule fois si absent
    const ensureBootstrapBundle = (callback) => {
        if (window.bootstrap && window.bootstrap.Collapse) {
            callback();
            return;
        }
        const existing = document.querySelector('script[data-pafic-bs-bundle="1"]');
        if (existing) {
            existing.addEventListener('load', callback, { once: true });
            existing.addEventListener('error', callback, { once: true });
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
        script.dataset.paficBsBundle = '1';
        script.async = false;
        script.onload = callback;
        script.onerror = callback;
        document.body.appendChild(script);
    };

    const initMobileMenu = () => {
        const navToggler = document.querySelector('.navbar-toggler[data-bs-target="#paficNav"], .pafic-menu-toggler');
        const navCollapse = document.getElementById('paficNav');
        if (!navToggler || !navCollapse) return;

        if (navCollapse.dataset.paficCollapseEventsBound !== '1') {
            navCollapse.dataset.paficCollapseEventsBound = '1';
            navCollapse.addEventListener('shown.bs.collapse', () => {
                navToggler.setAttribute('aria-expanded', 'true');
            });
            navCollapse.addEventListener('hidden.bs.collapse', () => {
                navToggler.setAttribute('aria-expanded', 'false');
            });
        }

        if (navToggler.dataset.paficMenuBound !== '1') {
            navToggler.dataset.paficMenuBound = '1';
            navToggler.addEventListener('click', (event) => {
                if (window.innerWidth >= 992) return;
                if (window.bootstrap && window.bootstrap.Collapse) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();
                const willOpen = !navCollapse.classList.contains('show');
                navCollapse.classList.toggle('show', willOpen);
                navToggler.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });

            navCollapse.querySelectorAll('.nav-link, .btn').forEach((el) => {
                el.addEventListener('click', () => {
                    if (window.innerWidth >= 992) return;
                    if (window.bootstrap && window.bootstrap.Collapse) {
                        const instance = window.bootstrap.Collapse.getInstance(navCollapse);
                        if (instance) {
                            instance.hide();
                            return;
                        }
                    }
                    navCollapse.classList.remove('show');
                    navToggler.setAttribute('aria-expanded', 'false');
                });
            });
        }
    };

    try {
        // 1. Fermeture fiable du preloader
        hidePreloader();
        window.addEventListener('DOMContentLoaded', hidePreloader, { once: true });
        window.addEventListener('load', hidePreloader, { once: true });
        window.addEventListener('pageshow', hidePreloader);
        setTimeout(hidePreloader, 1500);

        // 1b. Menu mobile fiable sur toutes les pages
        initMobileMenu();
        ensureBootstrapBundle(initMobileMenu);

        // 2. Masquage de la navbar au scroll vers le bas, réapparition au scroll vers le haut
        const navbar = document.querySelector('.navbar-pafic-hero');
        if (navbar) {
            let lastScrollY = Math.max(window.scrollY || window.pageYOffset || 0, 0);
            let ticking = false;
            const scrollThreshold = 10;
            const hideAfterOffset = 110;

            const updateNavbarVisibility = () => {
                const currentScrollY = Math.max(window.scrollY || window.pageYOffset || 0, 0);
                const diff = currentScrollY - lastScrollY;
                const openMenu = navbar.querySelector('.navbar-collapse.show');

                if (currentScrollY <= hideAfterOffset) {
                    navbar.classList.remove('is-hidden');
                } else if (diff > scrollThreshold && !openMenu) {
                    navbar.classList.add('is-hidden');
                } else if (diff < -scrollThreshold) {
                    navbar.classList.remove('is-hidden');
                }

                lastScrollY = currentScrollY;
                ticking = false;
            };

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateNavbarVisibility);
                    ticking = true;
                }
            }, { passive: true });
        }

        // 3. Smooth scroll sur les ancres internes & transition de navigation
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (
                !href ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.target === '_blank' ||
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            if (href.startsWith('#') && href.length > 1) {
                const targetElement = document.querySelector(href);
                if (targetElement) {
                    event.preventDefault();
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.pushState(null, '', href);
                }
                return;
            }

            const targetUrl = new URL(href, window.location.href);
            if (targetUrl.origin === window.location.origin && preloader) {
                preloader.style.display = 'flex';
                preloader.classList.remove('is-hidden');
            }
        });

        // 4. Révélation progressive des éléments au défilement
        const revealElements = document.querySelectorAll('.pafic-reveal');
        if (revealElements.length > 0) {
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealElements.forEach((element) => revealObserver.observe(element));
            } else {
                revealElements.forEach((element) => element.classList.add('is-visible'));
            }
        }

        // 5. Bascule Mode Sombre / Mode Clair (bouton icône animé)
        const themeToggleBtn = document.getElementById('btn-theme-toggle');
        const rootEl = document.documentElement;
        const themeStorageKey = 'pafic_theme_mode';

        const syncButtonAccessibility = (isDark) => {
            if (!themeToggleBtn) return;
            const nextActionLabel = isDark ? 'Passer en mode clair' : 'Passer en mode sombre';
            themeToggleBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            themeToggleBtn.setAttribute('aria-label', nextActionLabel);
            themeToggleBtn.setAttribute('title', nextActionLabel);
        };

        const applyTheme = (mode, animate = false) => {
            const isDark = mode === 'dark';
            rootEl.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
            rootEl.classList.toggle('pafic-dark', isDark);
            syncButtonAccessibility(isDark);

            if (animate && themeToggleBtn) {
                themeToggleBtn.classList.remove('is-animating');
                void themeToggleBtn.offsetWidth;
                themeToggleBtn.classList.add('is-animating');
            }
        };

        let savedTheme = null;
        try {
            savedTheme = window.localStorage.getItem(themeStorageKey);
        } catch (e) {
            savedTheme = null;
        }

        if (savedTheme === 'dark' || savedTheme === 'light') {
            applyTheme(savedTheme, false);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            applyTheme('dark', false);
        } else {
            applyTheme('light', false);
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('animationend', () => {
                themeToggleBtn.classList.remove('is-animating');
            });

            themeToggleBtn.addEventListener('click', () => {
                const nextTheme = rootEl.classList.contains('pafic-dark') ? 'light' : 'dark';
                applyTheme(nextTheme, true);
                try {
                    window.localStorage.setItem(themeStorageKey, nextTheme);
                } catch (e) {
                    // Ignore si localStorage est bloqué
                }
            });
        }
    } catch (error) {
        hidePreloader();
    }
})();
</script>
</body>
</html>