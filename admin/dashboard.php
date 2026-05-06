<?php
// ============================================================
//  admin/dashboard.php  –  Tableau de bord administrateur
// ============================================================
require_once '../includes/session.php';
require_once '../classes/pdo.php';
require_once '../classes/Produit.php';
require_once '../classes/User.php';
require_once '../classes/Commande.php';

requireAdmin();

$produit  = new Produit();
$user     = new User();
$commande = new Commande();

// Stats
$stats   = $commande->statsCommandes();
$nbProds = $produit->compterProduits();
$users   = $user->listeUsers();
$nbUsers = 0; $tmpU = $user->listeUsers();
while ($tmpU->fetch()) $nbUsers++;

// Dernières commandes
$dernieresCommandes = $commande->toutesLesCommandes();
?>
<?php include '../includes/header.php'; ?>

<div class="d-flex" style="min-height:90vh;">

    <!-- ── Sidebar ─────────────────────────────────────────── -->
    <div class="admin-sidebar">
        <div class="admin-brand">
            <div style="font-size:1.8rem;"></div>
            <div class="text-white fw-bold" style="font-family:'Playfair Display',serif;">Admin Panel</div>
            <div class="small text-muted"><?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?></div>
        </div>
        <nav class="admin-nav nav flex-column mt-2">
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link" href="ajouterProduit.php"><i class="bi bi-plus-circle me-2"></i>Ajouter Produit</a>
            <a class="nav-link" href="../produits.php" target="_blank"><i class="bi bi-grid me-2"></i>Voir Boutique</a>
            <a class="nav-link" href="gestionCommandes.php"><i class="bi bi-box-seam me-2"></i>Commandes</a>
            <a class="nav-link" href="gestionUsers.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
            <hr style="border-color:rgba(240,98,146,.2);margin:8px 20px;">
            <a class="nav-link" href="../index.php"><i class="bi bi-house me-2"></i>Voir le site</a>
            <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
        </nav>
    </div>

    <!-- ── Contenu ─────────────────────────────────────────── -->
    <div class="admin-content flex-grow-1">
        <h3 class="mb-1" style="font-family:'Playfair Display',serif;color:#c2185b;">Tableau de bord</h3>
        <p class="text-muted mb-4">Bienvenue <?= htmlspecialchars($_SESSION['prenom']) ?> 👋</p>

        <!-- Statistiques -->
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Total commandes</div>
                            <div class="stat-number"><?= $stats['total_commandes'] ?></div>
                        </div>
                        <div style="font-size:2.5rem;">📦</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card" style="border-left-color:#4caf50;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Chiffre d'affaires</div>
                            <div class="stat-number" style="color:#4caf50;"><?= number_format($stats['chiffre_affaires'] ?? 0, 2, ',', ' ') ?> dt</div>
                        </div>
                        <div style="font-size:2.5rem;">💰</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card" style="border-left-color:#ff9800;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">En attente</div>
                            <div class="stat-number" style="color:#ff9800;"><?= $stats['en_attente'] ?></div>
                        </div>
                        <div style="font-size:2.5rem;">⏳</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card" style="border-left-color:#9c27b0;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Produits</div>
                            <div class="stat-number" style="color:#9c27b0;"><?= $nbProds ?></div>
                        </div>
                        <div style="font-size:2.5rem;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="row g-3 mb-5">
            <div class="col-md-3">
                <a href="ajouterProduit.php" class="btn btn-pink w-100 py-3">
                    <i class="bi bi-plus-circle fs-4 d-block mb-1"></i>Ajouter un produit
                </a>
            </div>
            <div class="col-md-3">
                <a href="gestionCommandes.php" class="btn btn-outline-pink w-100 py-3">
                    <i class="bi bi-box-seam fs-4 d-block mb-1"></i>Gérer les commandes
                </a>
            </div>
            <div class="col-md-3">
                <a href="gestionUsers.php" class="btn btn-outline-pink w-100 py-3">
                    <i class="bi bi-people fs-4 d-block mb-1"></i>Gérer les utilisateurs
                </a>
            </div>
            <div class="col-md-3">
                <a href="../produits.php" target="_blank" class="btn btn-outline-secondary w-100 py-3">
                    <i class="bi bi-eye fs-4 d-block mb-1"></i>Voir la boutique
                </a>
            </div>
        </div>

        <!-- Dernières commandes -->
        <div class="bg-white rounded-4 shadow-sm overflow-hidden">
            <div class="d-flex justify-content-between align-items-center p-4">
                <h6 class="fw-bold mb-0" style="font-family:'Playfair Display',serif;">Dernières commandes</h6>
                <a href="gestionCommandes.php" class="btn btn-sm btn-outline-pink">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="py-3">Client</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Statut</th>
                            <th class="py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cnt = 0;
                        while ($cmd = $dernieresCommandes->fetch(PDO::FETCH_ASSOC)):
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
                        <tr>
                            <td class="px-4 py-3">#<?= $cmd['id'] ?></td>
                            <td class="py-3"><?= htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']) ?></td>
                            <td class="py-3 fw-semibold"><?= number_format($cmd['total'], 2, ',', ' ') ?> dt</td>
                            <td class="py-3"><span class="badge-statut <?= $badgeClass ?>"><?= ucfirst($cmd['statut']) ?></span></td>
                            <td class="py-3 text-muted small"><?= date('d/m/Y', strtotime($cmd['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
