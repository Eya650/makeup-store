<?php
// ============================================================
//  panier.php  –  Panier d'achat (basé sur SESSION)
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/Produit.php';

$produit = new Produit();

// ── Actions ────────────────────────────────────────────────
$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'ajouter' && $id > 0)
{
    $p = $produit->getProduitById($id);
    if ($p) {
        $quantite = isset($_GET['quantite']) && is_numeric($_GET['quantite']) ? max(1,(int)$_GET['quantite']) : 1;
        ajouterAuPanier($p['id'], $p['nom'], $p['prix'], $p['image'], $quantite);
        header('Location: panier.php?success=ajoute');
        exit();
    }
}

if ($action === 'supprimer' && $id > 0) {
    unset($_SESSION['panier'][$id]);
    header('Location: panier.php');
    exit();
}

if ($action === 'vider') {
    unset($_SESSION['panier']);
    header('Location: panier.php');
    exit();
}

if ($action === 'modifier' && $id > 0) {
    $quantite = isset($_POST['quantite']) && is_numeric($_POST['quantite']) ? max(1,(int)$_POST['quantite']) : 1;
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]['quantite'] = $quantite;
    }
    header('Location: panier.php');
    exit();
}

$panier = $_SESSION['panier'] ?? [];
$total  = totalPanier();
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-bag-heart me-2"></i>Mon Panier</h1>
        <p class="text-muted mb-0"><?= nombreArticlesPanier() ?> article(s)</p>
    </div>
</div>

<div class="container mb-5">

    <?php if (isset($_GET['success']) && $_GET['success'] === 'ajoute'): ?>
    <div class="alert alert-info alert-auto d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>Produit ajouté au panier avec succès !</span>
    </div>
    <?php endif; ?>

    <?php if (!empty($panier)): ?>
    <div class="row g-4">

        <!-- ── Tableau panier ─────────────────────────────── -->
        <div class="col-lg-8">
            <div class="bg-white rounded-4 shadow-sm overflow-hidden">
                <table class="table cart-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="py-3 px-4">Produit</th>
                            <th class="py-3 text-center">Prix</th>
                            <th class="py-3 text-center">Quantité</th>
                            <th class="py-3 text-center">Sous-total</th>
                            <th class="py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($panier as $item): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 overflow-hidden bg-pink-pale d-flex align-items-center justify-content-center" style="width:64px;height:64px;flex-shrink:0;">
                                        <?php if (file_exists('images/' . $item['image'])): ?>
                                            <img src="images/<?= htmlspecialchars($item['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                                        <?php else: ?>
                                            <span style="font-size:2rem;"></span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="fw-semibold"><?= htmlspecialchars($item['nom']) ?></span>
                                </div>
                            </td>
                            <td class="text-center fw-semibold"><?= number_format($item['prix'], 2, ',', ' ') ?> dt</td>
                            <td class="text-center">
                                <form action="panier.php?action=modifier&id=<?= $item['id'] ?>" method="POST" class="d-flex justify-content-center">
                                    <div class="input-group" style="width:110px;">
                                        <input type="number" name="quantite" value="<?= $item['quantite'] ?>"
                                               min="1" class="form-control text-center qty-input">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-check2"></i>
                                        </button>
                                    </div>
                                </form>
                            </td>
                            <td class="text-center fw-bold" style="color:var(--pink-dark);">
                                <?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> dt
                            </td>
                            <td class="text-center">
                                <a href="panier.php?action=supprimer&id=<?= $item['id'] ?>"
                                   class="btn btn-sm btn-danger rounded-pill btn-delete-confirm"
                                   title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="produits.php" class="btn btn-outline-pink">
                    <i class="bi bi-arrow-left me-2"></i>Continuer les achats
                </a>
                <a href="panier.php?action=vider" class="btn btn-outline-danger btn-delete-confirm">
                    <i class="bi bi-trash3 me-2"></i>Vider le panier
                </a>
            </div>
        </div>

        <!-- ── Résumé ──────────────────────────────────────── -->
        <div class="col-lg-4">
            <div class="cart-summary sticky-top" style="top:90px;">
                <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
                    Résumé de commande
                </h5>
                <div class="d-flex justify-content-between mb-2 text-muted">
                    <span>Sous-total</span>
                    <span><?= number_format($total, 2, ',', ' ') ?> dt</span>
                </div>
                <div class="d-flex justify-content-between mb-2 text-muted">
                    <span>Livraison</span>
                    <span class="text-success"><?= $total >= 50 ? 'Gratuite' : '4,99 dt' ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="cart-total">
                        <?= number_format($total >= 50 ? $total : $total + 4.99, 2, ',', ' ') ?> dt
                    </span>
                </div>
                <?php if ($total < 50): ?>
                <div class="alert alert-info mb-3 py-2 small">
                    <i class="bi bi-truck me-1"></i>Plus que <strong><?= number_format(50 - $total, 2, ',', ' ') ?> dt</strong> pour la livraison gratuite !
                </div>
                <?php endif; ?>
                <?php if (estConnecte()): ?>
                <a href="commande.php" class="btn btn-pink w-100 py-3">
                    <i class="bi bi-credit-card me-2"></i>Passer la commande
                </a>
                <?php else: ?>
                <a href="login.php?redirect=commande.php" class="btn btn-pink w-100 py-3">
                    <i class="bi bi-person me-2"></i>Connectez-vous pour commander
                </a>
                <?php endif; ?>
                <!-- Paiements acceptés -->
                <div class="text-center mt-3">
                    <small class="text-muted d-block mb-2">Paiements acceptés</small>
                    <div class="d-flex justify-content-center gap-2">
                        <span class="badge bg-light text-dark border">💳 Visa</span>
                        <span class="badge bg-light text-dark border">💳 Mastercard</span>
                        <span class="badge bg-light text-dark border">💰 PayPal</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- Panier vide -->
    <div class="text-center py-5">
        <div style="font-size:6rem;line-height:1;">🛍️</div>
        <h3 class="mt-4 mb-2" style="font-family:'Playfair Display',serif;">Votre panier est vide</h3>
        <p class="text-muted mb-4">Découvrez nos produits et faites-vous plaisir !</p>
        <a href="produits.php" class="btn btn-pink px-5 py-2">
            <i class="bi bi-bag-heart me-2"></i>Parcourir la boutique
        </a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
