<?php
// ============================================================
//  produits.php  –  Liste des produits (pagination, filtre, recherche)
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/Produit.php';

$produit   = new Produit();
$categories = $produit->listeCategories();

// Paramètres URL
$categorie = isset($_GET['categorie']) ? trim($_GET['categorie']) : '';
$recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
$page      = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limite    = 8;
$debut     = ($page - 1) * $limite;

// Pagination
$total       = $produit->compterProduits($categorie, $recherche);
$nbPages     = ceil($total / $limite);
$produits    = $produit->produitsParPage($debut, $limite, $categorie, $recherche);
?>
<?php include 'includes/header.php'; ?>

<!-- ══ EN-TÊTE PAGE ════════════════════════════════════════ -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-pink">Accueil</a></li>
                <li class="breadcrumb-item active">Produits</li>
            </ol>
        </nav>
        <h1>
            <?php if ($categorie): ?>
                <?= htmlspecialchars($categorie) ?>
            <?php elseif ($recherche): ?>
                Résultats pour "<?= htmlspecialchars($recherche) ?>"
            <?php else: ?>
                Tous nos produits
            <?php endif; ?>
        </h1>
        <p class="text-muted mb-0"><?= $total ?> produit(s) trouvé(s)</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">

        <!-- ── Sidebar filtres ───────────────────────────── -->
        <div class="col-lg-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border border-pink-light">
                <h6 class="fw-bold mb-3" style="color:#c2185b;"><i class="bi bi-funnel me-2"></i>Filtrer par catégorie</h6>
                <div class="d-flex flex-column gap-2">
                    <a href="produits.php" class="btn btn-sm <?= !$categorie ? 'btn-pink' : 'btn-outline-pink' ?> text-start">
                        Toutes les catégories
                    </a>
                    <?php
                    // Rewind categories
                    $categories2 = $produit->listeCategories();
                    while ($cat = $categories2->fetch(PDO::FETCH_ASSOC)):
                    $isActive = $categorie === $cat['categorie'];
                    ?>
                    <a href="produits.php?categorie=<?= urlencode($cat['categorie']) ?>"
                       class="btn btn-sm <?= $isActive ? 'btn-pink' : 'btn-outline-pink' ?> text-start">
                        <?= htmlspecialchars($cat['categorie']) ?>
                    </a>
                    <?php endwhile; ?>
                </div>

                <hr class="my-3">
                <h6 class="fw-bold mb-3" style="color:#c2185b;"><i class="bi bi-search me-2"></i>Recherche</h6>
                <form method="GET" action="produits.php">
                    <?php if ($categorie): ?>
                    <input type="hidden" name="categorie" value="<?= htmlspecialchars($categorie) ?>">
                    <?php endif; ?>
                    <div class="input-group">
                        <input type="text" class="form-control" name="recherche"
                               placeholder="Mot-clé..." value="<?= htmlspecialchars($recherche) ?>">
                        <button class="btn btn-pink" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ── Grille produits ───────────────────────────── -->
        <div class="col-lg-9">
            <?php if ($produits && $produits->rowCount() > 0): ?>
            <div class="row g-4">
                <?php while ($p = $produits->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="col-12 col-sm-6 col-md-4 col-xl-4 fade-in-up">
                    <div class="product-card h-100">
                        <div class="product-img-wrap">
                            <span class="product-badge"><?= htmlspecialchars($p['categorie']) ?></span>
                            <?php if (file_exists('images/' . $p['image'])): ?>
                                <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                            <?php else: ?>
                                <div class="img-placeholder">💄</div>
                            <?php endif; ?>
                            <div class="product-overlay">
                                <a href="detailsProduit.php?id=<?= $p['id'] ?>" class="btn btn-light btn-sm rounded-pill">
                                    <i class="bi bi-eye"></i> Voir
                                </a>
                                <a href="panier.php?action=ajouter&id=<?= $p['id'] ?>" class="btn btn-light btn-sm rounded-pill">
                                    <i class="bi bi-bag-plus"></i>
                                </a>
                            </div>
                        </div>
                        <div class="product-body">
                            <span class="product-cat"><?= htmlspecialchars($p['categorie']) ?></span>
                            <h6 class="product-name"><?= htmlspecialchars($p['nom']) ?></h6>
                            <p class="text-muted small mb-2" style="line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <?= htmlspecialchars($p['description']) ?>
                            </p>
                            <div class="stars mb-2">★★★★★</div>
                            <?php
                            $stockClass = $p['stock'] > 10 ? 'stock-ok' : ($p['stock'] > 0 ? 'stock-low' : 'stock-empty');
                            $stockTxt   = $p['stock'] > 10 ? 'En stock' : ($p['stock'] > 0 ? "Reste {$p['stock']}" : 'Épuisé');
                            ?>
                            <span class="stock-badge <?= $stockClass ?> mb-2"><?= $stockTxt ?></span>
                            <div class="d-flex align-items-center justify-content-between mt-auto pt-2">
                                <span class="product-price"><?= number_format($p['prix'], 2, ',', ' ') ?> €</span>
                                <?php if ($p['stock'] > 0): ?>
                                <a href="panier.php?action=ajouter&id=<?= $p['id'] ?>" class="btn btn-pink btn-sm px-3">
                                    <i class="bi bi-bag-plus"></i>
                                </a>
                                <?php else: ?>
                                <button class="btn btn-secondary btn-sm px-3" disabled>Épuisé</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- ── Pagination ────────────────────────────── -->
            <?php if ($nbPages > 1): ?>
            <nav class="mt-5 d-flex justify-content-center">
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page - 1 ?>&categorie=<?= urlencode($categorie) ?>&recherche=<?= urlencode($recherche) ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&categorie=<?= urlencode($categorie) ?>&recherche=<?= urlencode($recherche) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                    <?php endfor; ?>
                    <?php if ($page < $nbPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $page + 1 ?>&categorie=<?= urlencode($categorie) ?>&recherche=<?= urlencode($recherche) ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

            <?php else: ?>
            <div class="text-center py-5">
                <div style="font-size:5rem;">🔍</div>
                <h4 class="text-muted mt-3">Aucun produit trouvé</h4>
                <p class="text-muted">Essayez une autre recherche ou catégorie.</p>
                <a href="produits.php" class="btn btn-pink mt-2">Voir tous les produits</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
