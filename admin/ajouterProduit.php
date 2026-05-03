<?php
// ============================================================
//  admin/ajouterProduit.php  –  Ajouter un produit
// ============================================================
require_once '../includes/session.php';
require_once '../classes/pdo.php';
require_once '../classes/Produit.php';

requireAdmin();

$message = '';
$categories = ['Rouge à Lèvres','Fond de Teint','Mascara','Palettes','Blush'];

// ── Traitement formulaire ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $nom        = trim(htmlspecialchars($_POST['nom']         ?? ''));
    $description= trim(htmlspecialchars($_POST['description'] ?? ''));
    $prix       = floatval($_POST['prix']       ?? 0);
    $categorie  = trim(htmlspecialchars($_POST['categorie']   ?? ''));
    $stock      = intval($_POST['stock']        ?? 0);
    $nomImage   = 'default.jpg';

    // Upload image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0)
    {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $extsOk = ['jpg','jpeg','png','webp','gif'];

        if (in_array($ext, $extsOk)) {
            $nomImage = uniqid('prod_') . '.' . $ext;
            $dest = '../images/' . $nomImage;
            move_uploaded_file($_FILES['image']['tmp_name'], $dest);
        } else {
            $message = '<div class="alert alert-danger">Format image non supporté. Utilisez JPG, PNG ou WEBP.</div>';
        }
    }

    if (empty($nom) || $prix <= 0 || empty($categorie)) {
        $message = '<div class="alert alert-danger">Veuillez remplir tous les champs obligatoires.</div>';
    } elseif (empty($message)) {
        $produit = new Produit();
        $produit->nom         = $nom;
        $produit->description = $description;
        $produit->prix        = $prix;
        $produit->image       = $nomImage;
        $produit->categorie   = $categorie;
        $produit->stock       = $stock;
        $produit->ajouterProduit();

        $message = '<div class="alert alert-success alert-auto"><i class="bi bi-check-circle me-2"></i>Produit "' . $nom . '" ajouté avec succès !</div>';
    }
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
            <a class="nav-link active" href="ajouterProduit.php"><i class="bi bi-plus-circle me-2"></i>Ajouter Produit</a>
            <a class="nav-link" href="gestionCommandes.php"><i class="bi bi-box-seam me-2"></i>Commandes</a>
            <a class="nav-link" href="gestionUsers.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
            <hr style="border-color:rgba(240,98,146,.2);margin:8px 20px;">
            <a class="nav-link" href="../index.php"><i class="bi bi-house me-2"></i>Voir le site</a>
            <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
        </nav>
    </div>

    <!-- Contenu -->
    <div class="admin-content flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="font-family:'Playfair Display',serif;color:#c2185b;">
                <i class="bi bi-plus-circle me-2"></i>Ajouter un produit
            </h3>
            <a href="../produits.php" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-eye me-1"></i>Voir la boutique
            </a>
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
                                       placeholder="Ex: Rouge à Lèvres Velours Noir" required
                                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Catégorie *</label>
                                <select name="categorie" class="form-select" required>
                                    <option value="">-- Sélectionner --</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>" <?= ($_POST['categorie'] ?? '') === $cat ? 'selected' : '' ?>>
                                        <?= $cat ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Prix (€) *</label>
                                <input type="number" name="prix" class="form-control"
                                       placeholder="0.00" step="0.01" min="0" required
                                       value="<?= htmlspecialchars($_POST['prix'] ?? '') ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Stock</label>
                                <input type="number" name="stock" class="form-control"
                                       placeholder="0" min="0"
                                       value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control" rows="4"
                                          placeholder="Décrivez les caractéristiques du produit, ses ingrédients, son utilisation..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Upload image -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo du produit</label>
                        <div class="border-2 border-dashed rounded-3 p-4 text-center" style="border:2px dashed #f48fb1;background:#fff0f5;cursor:pointer;" onclick="document.getElementById('imageInput').click()">
                            <img id="imagePreview" src="" alt="" style="display:none;max-height:180px;border-radius:10px;margin-bottom:10px;object-fit:contain;">
                            <div id="uploadPlaceholder">
                                <i class="bi bi-image fs-1 text-pink"></i>
                                <p class="text-muted small mt-2 mb-0">Cliquez ou glissez une image<br>JPG, PNG, WEBP</p>
                            </div>
                            <input type="file" id="imageInput" name="image" class="d-none"
                                   accept=".jpg,.jpeg,.png,.webp,.gif">
                        </div>
                        <small class="text-muted">Taille recommandée : 600×600px</small>
                    </div>

                    <div class="col-12 border-top pt-3 mt-2">
                        <button type="submit" class="btn btn-pink px-5 py-2">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter le produit
                        </button>
                        <button type="reset" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-x-circle me-1"></i>Réinitialiser
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Liste rapide des produits -->
        <h5 class="mt-5 mb-3 fw-bold" style="font-family:'Playfair Display',serif;color:#c2185b;">
            Produits existants
        </h5>
        <?php
        $produit = new Produit();
        $liste = $produit->listeProduits();
        ?>
        <div class="bg-white rounded-4 shadow-sm overflow-hidden">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Image</th>
                        <th class="py-3">Nom</th>
                        <th class="py-3">Catégorie</th>
                        <th class="py-3">Prix</th>
                        <th class="py-3">Stock</th>
                        <th class="py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = $liste->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td class="px-4 py-2">
                            <div class="rounded-2 overflow-hidden bg-pink-pale d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <?php if (file_exists('../images/' . $p['image'])): ?>
                                    <img src="../images/<?= htmlspecialchars($p['image']) ?>" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <span>💄</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="py-2 fw-semibold"><?= htmlspecialchars($p['nom']) ?></td>
                        <td class="py-2"><span class="badge bg-pink-pale text-pink px-3"><?= htmlspecialchars($p['categorie']) ?></span></td>
                        <td class="py-2 fw-bold" style="color:#c2185b;"><?= number_format($p['prix'], 2, ',', ' ') ?> €</td>
                        <td class="py-2">
                            <?php if ($p['stock'] > 10): ?>
                                <span class="stock-badge stock-ok"><?= $p['stock'] ?></span>
                            <?php elseif ($p['stock'] > 0): ?>
                                <span class="stock-badge stock-low"><?= $p['stock'] ?></span>
                            <?php else: ?>
                                <span class="stock-badge stock-empty">0</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-2 text-center">
                            <a href="modifierProduit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="supprimerProduit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm" title="Supprimer">
                                <i class="bi bi-trash3"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
