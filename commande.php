<?php
// ============================================================
//  commande.php  –  Passer commande + voir mes commandes
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/Commande.php';
require_once 'classes/User.php';

requireConnexion();

$commande = new Commande();
$user     = new User();
$userData = $user->getUserById($_SESSION['user_id']);

$message = '';

// ── Traitement formulaire commande ─────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['passer_commande']))
{
    $panier = $_SESSION['panier'] ?? [];

    if (empty($panier)) {
        $message = '<div class="alert alert-danger">Votre panier est vide !</div>';
    } else {
        $commande->user_id           = $_SESSION['user_id'];
        $commande->total             = totalPanier() + (totalPanier() < 50 ? 4.99 : 0);
        $commande->adresse_livraison = trim(htmlspecialchars($_POST['adresse_livraison']));

        $commande_id = $commande->passerCommande($panier);

        unset($_SESSION['panier']);
        header('Location: commande.php?success=' . $commande_id);
        exit();
    }
}

// Mes commandes
$mesCommandes = $commande->commandesByUser($_SESSION['user_id']);
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-box-seam me-2"></i>Mes Commandes</h1>
    </div>
</div>

<div class="container mb-5">

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success d-flex align-items-center gap-3 mb-4 p-4">
        <i class="bi bi-check-circle-fill fs-3"></i>
        <div>
            <strong>Commande #<?= (int)$_GET['success'] ?> confirmée !</strong><br>
            Merci pour votre achat. Vous recevrez une confirmation par email.
        </div>
    </div>
    <?php endif; ?>

    <?php echo $message; ?>

    <div class="row g-5">

        <!-- ── Formulaire nouvelle commande ─────────────────── -->
        <?php if (!empty($_SESSION['panier'])): ?>
        <div class="col-lg-5">
            <div class="bg-white rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
                    <i class="bi bi-bag-check me-2"></i>Finaliser ma commande
                </h5>

                <!-- Récap panier -->
                <div class="mb-4">
                    <?php foreach ($_SESSION['panier'] as $item): ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="small"><?= htmlspecialchars($item['nom']) ?> × <?= $item['quantite'] ?></span>
                        <span class="fw-semibold small"><?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> dt</span>
                    </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between pt-3 fw-bold">
                        <span>Total</span>
                        <span style="color:var(--pink-dark);font-size:1.1rem;">
                            <?= number_format(totalPanier() + (totalPanier() < 50 ? 4.99 : 0), 2, ',', ' ') ?> dt
                        </span>
                    </div>
                </div>

                <!-- Formulaire -->
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-geo-alt me-1"></i>Adresse de livraison</label>
                        <textarea name="adresse_livraison" class="form-control" rows="3" required
                                  placeholder="Numéro, rue, code postal, ville"><?= htmlspecialchars($userData['adresse'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-telephone me-1"></i>Téléphone</label>
                        <input type="tel" class="form-control" value="<?= htmlspecialchars($userData['telephone'] ?? '') ?>" readonly>
                    </div>
                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-credit-card me-1"></i>Moyen de paiement</label>
                        <select class="form-select">
                            <option>💳 Carte bancaire</option>
                            <option>💰 PayPal</option>
                            <option>💵 Virement bancaire</option>
                        </select>
                        <small class="text-muted">Mode démo — aucun paiement réel</small>
                    </div>
                    <button type="submit" name="passer_commande" class="btn btn-pink w-100 py-3">
                        <i class="bi bi-check2-circle me-2"></i>Confirmer la commande
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- ── Historique commandes ──────────────────────────── -->
        <div class="col-lg-<?= !empty($_SESSION['panier']) ? '7' : '12' ?>">
            <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
                <i class="bi bi-clock-history me-2"></i>Historique de mes commandes
            </h5>

            <?php $cmd = $mesCommandes->fetch(PDO::FETCH_ASSOC); ?>
            <?php if ($cmd): ?>
            <div class="d-flex flex-column gap-3">
                <?php
                $statut = $cmd['statut'];
                if ($cmd['statut'] == 'en attente') {
                    $badgeClass = 'statut-attente';
                } elseif ($cmd['statut'] == 'confirmée') {
                    $badgeClass = 'statut-confirme';
                } elseif ($cmd['statut'] == 'livrée') {
                    $badgeClass = 'statut-livre';
                } elseif ($cmd['statut'] == 'annulée') {
                    $badgeClass = 'statut-annule';
                } else {
                    $badgeClass = 'statut-attente';
                }
                ?>
                <div class="bg-white rounded-4 shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <span class="fw-bold fs-6">Commande #<?= $cmd['id'] ?></span>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-calendar me-1"></i>
                                <?= date('d/m/Y à H:i', strtotime($cmd['created_at'])) ?>
                            </div>
                        </div>
                        <span class="badge-statut <?= $badgeClass ?>"><?= ucfirst($statut) ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-geo-alt text-muted me-1"></i>
                            <small class="text-muted"><?= htmlspecialchars($cmd['adresse_livraison']) ?></small>
                        </div>
                        <span class="fw-bold" style="color:var(--pink-dark);font-size:1.1rem;">
                            <?= number_format($cmd['total'], 2, ',', ' ') ?> dt
                        </span>
                    </div>
                </div>
                <?php while ($cmd = $mesCommandes->fetch(PDO::FETCH_ASSOC)); ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <div style="font-size:4rem;">📦</div>
                <h5 class="mt-3 text-muted">Aucune commande pour le moment</h5>
                <a href="produits.php" class="btn btn-pink mt-3">Commencer vos achats</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
