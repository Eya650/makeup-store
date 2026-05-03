<?php
// ============================================================
//  detailsProduit.php  –  Détail d'un produit
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/Produit.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: produits.php');
    exit();
}

$produit = new Produit();
$p = $produit->getProduitById((int)$_GET['id']);

if (!$p) {
    header('Location: produits.php');
    exit();
}

// Produits similaires
$similaires = $produit->produitsByCategorie($p['categorie']);
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-pink">Accueil</a></li>
            <li class="breadcrumb-item"><a href="produits.php" class="text-pink">Produits</a></li>
            <li class="breadcrumb-item"><a href="produits.php?categorie=<?= urlencode($p['categorie']) ?>" class="text-pink"><?= htmlspecialchars($p['categorie']) ?></a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($p['nom']) ?></li>
        </ol>
    </nav>

    <div class="row g-5">

        <!-- ── Image produit ─────────────────────────────── -->
        <div class="col-lg-5">
            <div class="detail-img bg-pink-pale d-flex align-items-center justify-content-center" style="min-height:400px;">
                <?php if (file_exists('images/' . $p['image'])): ?>
                    <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" class="img-fluid" style="max-height:400px;object-fit:contain;padding:20px;">
                <?php else: ?>
                    <div style="font-size:10rem;">💄</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Infos produit ─────────────────────────────── -->
        <div class="col-lg-7">
            <span class="badge mb-3 px-3 py-2" style="background:var(--pink-light);color:var(--pink-dark);font-size:.85rem;">
                <?= htmlspecialchars($p['categorie']) ?>
            </span>
            <h1 class="h2 mb-2" style="font-family:'Playfair Display',serif;color:#1a1a1a;">
                <?= htmlspecialchars($p['nom']) ?>
            </h1>
            <div class="stars mb-3" style="font-size:1.1rem;">★★★★★ <small class="text-muted ms-2">(128 avis)</small></div>

            <div class="detail-price mb-3"><?= number_format($p['prix'], 2, ',', ' ') ?> €</div>

            <p class="text-muted mb-4" style="line-height:1.8;">
                <?= nl2br(htmlspecialchars($p['description'])) ?>
            </p>

            <!-- Stock -->
            <?php
            $stockClass = $p['stock'] > 10 ? 'stock-ok' : ($p['stock'] > 0 ? 'stock-low' : 'stock-empty');
            $stockTxt   = $p['stock'] > 10 ? '✓ En stock' : ($p['stock'] > 0 ? "⚠ Seulement {$p['stock']} en stock" : '✗ Épuisé');
            ?>
            <span class="stock-badge <?= $stockClass ?> mb-4 d-inline-block">
                <?= $stockTxt ?>
            </span>

            <!-- Ajouter au panier -->
            <?php if ($p['stock'] > 0): ?>
            <form action="panier.php" method="GET" class="d-flex align-items-center gap-3 mt-4">
                <input type="hidden" name="action" value="ajouter">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <div class="input-group" style="width:130px;">
                    <button class="btn btn-outline-secondary" type="button"
                        onclick="let i=document.getElementById('qty');if(i.value>1)i.value--">−</button>
                    <input type="number" class="form-control text-center qty-input" name="quantite"
                           id="qty" value="1" min="1" max="<?= $p['stock'] ?>">
                    <button class="btn btn-outline-secondary" type="button"
                        onclick="let i=document.getElementById('qty');if(i.value<<?= $p['stock'] ?>)i.value++">+</button>
                </div>
                <button type="submit" class="btn btn-pink px-4 py-2">
                    <i class="bi bi-bag-plus me-2"></i>Ajouter au panier
                </button>
            </form>
            <?php else: ?>
            <button class="btn btn-secondary px-4 py-2 mt-4" disabled>
                <i class="bi bi-x-circle me-2"></i>Produit épuisé
            </button>
            <?php endif; ?>

            <!-- Avantages -->
            <div class="row g-3 mt-4">
                <div class="col-4">
                    <div class="text-center p-3 bg-pink-pale rounded-3">
                        <i class="bi bi-truck fs-4 text-pink"></i>
                        <div class="small mt-1 fw-semibold">Livraison 48h</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-3 bg-pink-pale rounded-3">
                        <i class="bi bi-arrow-counterclockwise fs-4 text-pink"></i>
                        <div class="small mt-1 fw-semibold">30j retours</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-3 bg-pink-pale rounded-3">
                        <i class="bi bi-shield-check fs-4 text-pink"></i>
                        <div class="small mt-1 fw-semibold">100% Authentique</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Produits similaires ─────────────────────────────── -->
    <hr class="my-5">
    <h3 class="section-title text-start mb-4">Produits similaires</h3>
    <div class="row g-4">
        <?php
        $count = 0;
        while ($sim = $similaires->fetch(PDO::FETCH_ASSOC)):
            if ($sim['id'] == $p['id'] || $count >= 4) continue;
            $count++;
        ?>
        <div class="col-6 col-md-3">
            <div class="product-card">
                <div class="product-img-wrap">
                    <?php if (file_exists('images/' . $sim['image'])): ?>
                        <img src="images/<?= htmlspecialchars($sim['image']) ?>" alt="<?= htmlspecialchars($sim['nom']) ?>">
                    <?php else: ?>
                        <div class="img-placeholder">💄</div>
                    <?php endif; ?>
                    <div class="product-overlay">
                        <a href="detailsProduit.php?id=<?= $sim['id'] ?>" class="btn btn-light btn-sm rounded-pill">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="panier.php?action=ajouter&id=<?= $sim['id'] ?>" class="btn btn-light btn-sm rounded-pill">
                            <i class="bi bi-bag-plus"></i>
                        </a>
                    </div>
                </div>
                <div class="product-body">
                    <h6 class="product-name"><?= htmlspecialchars($sim['nom']) ?></h6>
                    <span class="product-price"><?= number_format($sim['prix'], 2, ',', ' ') ?> €</span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
