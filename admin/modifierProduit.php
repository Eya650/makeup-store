<?php
// ============================================================
//  admin/modifierProduit.php  –  Modifier un produit
// ============================================================
require_once '../includes/session.php';
require_once '../classes/pdo.php';
require_once '../classes/Produit.php';

requireAdmin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ajouterProduit.php');
    exit();
}

$produit   = new Produit();
$p         = $produit->getProduitById((int)$_GET['id']);
$categories = ['Rouge à Lèvres','Fond de Teint','Mascara','Palettes','Blush','Skincare','Accessoires'];
$message   = '';

if (!$p) {
    header('Location: ajouterProduit.php');
    exit();
}

// ── Traitement modification ────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $produit->id          = (int)$_GET['id'];
    $produit->nom         = trim(htmlspecialchars($_POST['nom']         ?? ''));
    $produit->description = trim(htmlspecialchars($_POST['description'] ?? ''));
    $produit->prix        = floatval($_POST['prix']       ?? 0);
    $produit->categorie   = trim(htmlspecialchars($_POST['categorie']   ?? ''));
    $produit->stock       = intval($_POST['stock']        ?? 0);
    $produit->image       = $p['image']; // Image actuelle par défaut

    // Nouvelle image ?
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0)
    {
        $ext    = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $extsOk = ['jpg','jpeg','png','webp','gif'];

        if (in_array($ext, $extsOk)) {
            $nomImage = uniqid('prod_') . '.' . $ext;
            $dest = '../images/' . $nomImage;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                // Supprimer l'ancienne image si différente de default
                if ($p['image'] !== 'default.jpg' && file_exists('../images/' . $p['image'])) {
                    unlink('../images/' . $p['image']);
                }
                $produit->image = $nomImage;
            }
        }
    }

    $produit->modifierProduit();
    $p = $produit->getProduitById((int)$_GET['id']); // Rafraîchir
    $message = '<div class="alert alert-success alert-auto"><i class="bi bi-check-circle me-2"></i>Produit modifié avec succès !</div>';
}
?>
<?php include '../includes/header.php'; ?>

<div class="d-flex" style="min-height:90vh;">

    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="admin-brand">
            <div style="font-size:1.8rem;">💄</div>
            <div class="text-white fw-bold" style="font-family:'Playfair Display',serif;">Admin Panel</div>
        </div>
        <nav class="admin-nav nav flex-column mt-2">
            <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link active" href="ajouterProduit.php"><i class="bi bi-plus-circle me-2"></i>Produits</a>
            <a class="nav-link" href="gestionCommandes.php"><i class="bi bi-box-seam me-2"></i>Commandes</a>
            <a class="nav-link" href="gestionUsers.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
            <hr style="border-color:rgba(240,98,146,.2);margin:8px 20px;">
            <a class="nav-link" href="../index.php"><i class="bi bi-house me-2"></i>Voir le site</a>
            <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
        </nav>
    </div>

    <!-- Contenu -->
    <div class="admin-content flex-grow-1">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="ajouterProduit.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="mb-0" style="font-family:'Playfair Display',serif;color:#c2185b;">
                <i class="bi bi-pencil me-2"></i>Modifier le produit
            </h3>
        </div>

        <?= $message ?>

        <div class="bg-white rounded-4 shadow-sm p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-4">

                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Nom du produit *</label>
                                <input type="text" name="nom" class="form-control"
                                       value="<?= htmlspecialchars($p['nom']) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Catégorie *</label>
                                <select name="categorie" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>" <?= $p['categorie'] === $cat ? 'selected' : '' ?>>
                                        <?= $cat ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Prix (€) *</label>
                                <input type="number" name="prix" class="form-control"
                                       value="<?= $p['prix'] ?>" step="0.01" min="0" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Stock</label>
                                <input type="number" name="stock" class="form-control"
                                       value="<?= $p['stock'] ?>" min="0">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo actuelle</label>
                        <div class="rounded-3 overflow-hidden bg-pink-pale d-flex align-items-center justify-content-center mb-3" style="height:180px;">
                            <?php if (file_exists('../images/' . $p['image'])): ?>
                                <img src="../images/<?= htmlspecialchars($p['image']) ?>" id="imagePreview" style="max-height:180px;object-fit:contain;padding:10px;">
                            <?php else: ?>
                                <div id="imagePreview" style="font-size:5rem;">💄</div>
                            <?php endif; ?>
                        </div>
                        <label class="form-label fw-semibold">Changer la photo</label>
                        <input type="file" id="imageInput" name="image" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,.gif">
                        <small class="text-muted">Laisser vide pour garder l'image actuelle.</small>
                    </div>

                    <div class="col-12 border-top pt-3 mt-2">
                        <button type="submit" class="btn btn-pink px-5 py-2">
                            <i class="bi bi-save me-2"></i>Enregistrer les modifications
                        </button>
                        <a href="ajouterProduit.php" class="btn btn-outline-secondary ms-2">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
