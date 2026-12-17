<?php
/**
 * Barre de navigation supérieure de PAFIC SARL
 * Variable attendue :
 * - array $navigation : liste des liens ['label' => ..., 'url' => ...]
 */
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$navigation = $navigation ?? [
    ['label' => 'Accueil', 'url' => 'index.php'],
    ['label' => 'Entreprise', 'url' => 'a-propos.php'],
    ['label' => 'Secteurs', 'url' => 'secteurs.php'],
    ['label' => 'Production', 'url' => 'production.php'],
    ['label' => 'Points de vente', 'url' => 'points-de-vente.php'],
    ['label' => 'Contact', 'url' => 'contact.php'],
];
?>
<div class="pafic-top-bar"></div>
<nav class="navbar navbar-expand-lg navbar-dark navbar-pafic-hero sticky-top py-2">
    <div class="container">
        <!-- Logo PAFIC SARL (public/img/logo.jpg) -->
        <a class="navbar-brand d-flex align-items-center gap-2 py-0" href="index.php">
            <img src="img/logo.jpg"
                 alt="Logo PAFIC SARL"
                 class="rounded-2"
                 style="height: 40px; width: auto; object-fit: contain;"
                 onerror="this.onerror=null;this.src='assets/img/logo.jpg';">
        </a>

        <!-- Bouton Menu (mobile / petit écran) -->
        <button class="navbar-toggler pafic-menu-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#paficNav"
                aria-controls="paficNav"
                aria-expanded="false"
                aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Contenu pliable : tous les liens + bouton thème + bouton Points de vente -->
        <div class="collapse navbar-collapse" id="paficNav">
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-2 pt-3 pt-lg-0">
                <?php foreach ($navigation as $item): ?>
                    <?php
                    $url = (string) ($item['url'] ?? '#');
                    $label = (string) ($item['label'] ?? '');
                    $isActive = ($currentPage === basename($url));
                    ?>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase small fw-semibold py-2 py-lg-1 <?= $isActive ? 'active' : '' ?>"
                           href="<?= htmlspecialchars($url) ?>">
                            <?= htmlspecialchars($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex align-items-center justify-content-between justify-content-lg-end gap-2 mt-3 mt-lg-0 pb-2 pb-lg-0 border-top border-light border-opacity-10 border-lg-0 pt-3 pt-lg-0">
                <button id="btn-theme-toggle"
                        type="button"
                        class="pafic-theme-btn"
                        aria-label="Passer en mode sombre"
                        title="Passer en mode sombre"
                        aria-pressed="false">
                    <span class="pafic-theme-icon-wrap" id="theme-toggle-icon">
                        <svg class="pafic-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                        <svg class="pafic-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                    </span>
                </button>

                <a href="points-de-vente.php" class="btn btn-pafic-primary btn-sm px-3">
                    Points de vente
                </a>
            </div>
        </div>
    </div>
</nav>