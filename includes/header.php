<?php
$base = '/makeup-store/';
?>
<?php
// ============================================================
//  includes/header.php  –  En-tête commune à toutes les pages
// ============================================================
require_once __DIR__ . '/session.php';
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Make-Up Store</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- CSS personnalisé -->
    <link href="<?= $base ?>css/style.css" rel="stylesheet">
</head>
<body>

<!-- ══════════════════════════════════════════════
     NAVBAR
═══════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">

        <!-- Logo / Marque -->
        <a class="navbar-brand" href="<?= $base ?>index.php">
            <i class="bi bi-flower1"></i> Make-Up Store
        </a>

        <!-- Bouton toggle mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Liens -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>index.php"><i class="bi bi-house-heart"></i> Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>produits.php"><i class="bi bi-grid"></i> Produits</a>
                </li>
                <!-- Catégories dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-tags"></i> Catégories
                    </a>
                    <ul class="dropdown-menu shadow-sm">
                        <?php
                        $cats = ['Rouge à Lèvres','Fond de Teint','Mascara','Palettes','Blush'];
                        foreach ($cats as $cat):
                        ?>
                        <li>
                            <a class="dropdown-item" href="<?= $base ?>produits.php?categorie=<?= urlencode($cat) ?>">
                                <?= htmlspecialchars($cat) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>

            <!-- Recherche -->
            <form class="d-flex me-3 search-form" method="GET" action="<?= $base ?>produits.php">
                <input class="form-control search-input" type="search" name="recherche" placeholder="Rechercher..." value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
                <button class="btn btn-search ms-1" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <!-- Panier + Auth -->
            <ul class="navbar-nav align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?= $base ?>panier.php">
                        <i class="bi bi-bag-heart fs-5"></i>
                        <?php if (nombreArticlesPanier() > 0): ?>
                        <span class="badge-panier"><?= nombreArticlesPanier() ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if (estConnecte()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5"></i>
                        <?= htmlspecialchars($_SESSION['prenom'] ?? 'Mon compte') ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="<?= $base ?>profil.php"><i class="bi bi-person me-2"></i>Mon Profil</a></li>
                        <li><a class="dropdown-item" href="<?= $base ?>commande.php"><i class="bi bi-box me-2"></i>Mes Commandes</a></li>
                        <?php if (estAdmin()): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= $base ?>admin/dashboard.php"><i class="bi bi-shield-lock me-2"></i>Admin</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= $base ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="btn btn-outline-pink btn-sm" href="<?= $base ?>login.php">
                        <i class="bi bi-person"></i> Connexion
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-pink btn-sm" href="<?= $base ?>register.php">
                        <i class="bi bi-person-plus"></i> S'inscrire
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- ══ FIN NAVBAR ══ -->
