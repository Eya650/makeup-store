<?php
// ============================================================
//  index.php  –  Page d'accueil Make-Up Store
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/Produit.php';

$produit = new Produit();
$vedette = $produit->produitsEnVedette();
$categories = $produit->listeCategories();

// Icônes par catégorie
$icones = [
    'Rouge à Lèvres' => 'bi-heart-fill',
    'Fond de Teint'  => 'bi-droplet-fill',
    'Mascara'        => 'bi-eye-fill',
    'Palettes'       => 'bi-palette-fill',
    'Blush'          => 'bi-flower2',
    'Skincare'       => 'bi-stars',
    'Accessoires'    => 'bi-brush-fill',
];
?>
<?php include 'includes/header.php'; ?>

<!-- ══ HERO ════════════════════════════════════════════════ -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-in-up">
                <p class="text-uppercase fw-semibold mb-2" style="color:#c2185b;letter-spacing:2px;font-size:.85rem;">
                    ✨ Nouvelle collection printemps
                </p>
                <h1 class="hero-title">
                    Révèle ta<br>beauté intérieure
                </h1>
                <p class="hero-sub">
                    Maquillage de qualité professionnelle.<br>
                    Des teintes qui vous ressemblent.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="produits.php" class="btn btn-pink px-4 py-2">
                        <i class="bi bi-bag-heart me-2"></i>Découvrir la boutique
                    </a>
                    <a href="produits.php?categorie=Palettes" class="btn btn-outline-pink px-4 py-2">
                        Nouveautés →
                    </a>
                </div>
                <!-- Badges -->
                <div class="d-flex gap-4 mt-4">
                    <div class="text-center">
                        <div class="fw-bold fs-4" style="color:#c2185b;">500+</div>
                        <div class="small text-muted">Produits</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold fs-4" style="color:#c2185b;">48h</div>
                        <div class="small text-muted">Livraison</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold fs-4" style="color:#c2185b;">★ 4.9</div>
                        <div class="small text-muted">Avis clients</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <div class="hero-img-wrap">
                    <img src="images/hero-model.jpg" alt="Make-Up Store" class="hero-model-img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ CATÉGORIES ══════════════════════════════════════════ -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Nos Catégories</h2>
            <p class="text-muted mt-2">Trouvez vos produits favoris</p>
        </div>
        <div class="row g-3 justify-content-center">
            <?php while ($cat = $categories->fetch(PDO::FETCH_ASSOC)): ?>
            <?php $c = $cat['categorie']; $ic = $icones[$c] ?? 'bi-stars'; ?>
            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                <a href="produits.php?categorie=<?= urlencode($c) ?>" class="text-decoration-none">
                    <div class="category-card">
                        <i class="bi <?= $ic ?> category-icon"></i>
                        <div class="category-name"><?= htmlspecialchars($c) ?></div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- ══ PRODUITS EN VEDETTE ═════════════════════════════════ -->
<section class="py-5 bg-pink-pale">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="section-title mb-0">Nos Best-Sellers</h2>
                <p class="text-muted mt-2 mb-0">Les produits les plus aimés</p>
            </div>
            <a href="produits.php" class="btn btn-outline-pink">Voir tout →</a>
        </div>
        <div class="row g-4">
            <?php while ($p = $vedette->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 fade-in-up">
                <div class="product-card">
                    <div class="product-img-wrap">
                        <span class="product-badge"><?= htmlspecialchars($p['categorie']) ?></span>
                        <?php if (file_exists('images/' . $p['image'])): ?>
                            <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                        <?php else: ?>
                            <div class="img-placeholder">💄</div>
                        <?php endif; ?>
                        <div class="product-overlay">
                            <a href="detailsProduit.php?id=<?= $p['id'] ?>" class="btn btn-light btn-sm rounded-pill" data-bs-toggle="tooltip" title="Voir détails">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="panier.php?action=ajouter&id=<?= $p['id'] ?>" class="btn btn-light btn-sm rounded-pill" data-bs-toggle="tooltip" title="Ajouter au panier">
                                <i class="bi bi-bag-plus"></i>
                            </a>
                        </div>
                    </div>
                    <div class="product-body">
                        <span class="product-cat"><?= htmlspecialchars($p['categorie']) ?></span>
                        <h6 class="product-name"><?= htmlspecialchars($p['nom']) ?></h6>
                        <div class="stars mb-1">★★★★★</div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <span class="product-price"><?= number_format($p['prix'], 2, ',', ' ') ?> dt</span>
                            <a href="panier.php?action=ajouter&id=<?= $p['id'] ?>" class="btn btn-pink btn-sm px-3">
                                <i class="bi bi-bag-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- ══ BANDEAU PROMO ═══════════════════════════════════════ -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3 p-4 bg-white rounded-4 shadow-sm">
                    <div style="font-size:2.5rem;">🚚</div>
                    <div>
                        <div class="fw-bold">Livraison rapide</div>
                        <small class="text-muted">Gratuite dès 50dt</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3 p-4 bg-white rounded-4 shadow-sm">
                    <div style="font-size:2.5rem;">🔄</div>
                    <div>
                        <div class="fw-bold">Retours faciles</div>
                        <small class="text-muted">30 jours satisfait ou remboursé</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3 p-4 bg-white rounded-4 shadow-sm">
                    <div style="font-size:2.5rem;">🛡️</div>
                    <div>
                        <div class="fw-bold">Paiement sécurisé</div>
                        <small class="text-muted">Cryptage SSL 256 bits</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bouton scroll to top -->
<button id="scrollTopBtn" class="btn btn-pink position-fixed"
    style="bottom:30px;right:30px;display:none;width:45px;height:45px;border-radius:50%;align-items:center;justify-content:center;z-index:999;">
    <i class="bi bi-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>