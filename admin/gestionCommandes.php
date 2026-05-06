<?php
// ============================================================
//  admin/gestionCommandes.php  –  Gestion des commandes
// ============================================================
require_once '../includes/session.php';
require_once '../classes/pdo.php';
require_once '../classes/Commande.php';

requireAdmin();

$commande = new Commande();
$message  = '';

// ── Changer statut ─────────────────────────────────────────
if (isset($_GET['statut']) && isset($_GET['id']) && is_numeric($_GET['id']))
{
    $statutsOk = ['en attente','confirmée','expédiée','livrée','annulée'];
    if (in_array($_GET['statut'], $statutsOk)) {
        $commande->changerStatut((int)$_GET['id'], $_GET['statut']);
        $message = '<div class="alert alert-success alert-auto"><i class="bi bi-check-circle me-2"></i>Statut mis à jour !</div>';
    }
}

// ── Supprimer ──────────────────────────────────────────────
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $commande->supprimerCommande((int)$_GET['supprimer']);
    $message = '<div class="alert alert-info alert-auto">Commande supprimée.</div>';
}

$commandes = $commande->toutesLesCommandes();
$stats     = $commande->statsCommandes();
?>
<?php include '../includes/header.php'; ?>

<div class="d-flex" style="min-height:90vh;">

    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="admin-brand">
            <div style="font-size:1.8rem;"></div>
            <div class="text-white fw-bold" style="font-family:'Playfair Display',serif;">Admin Panel</div>
        </div>
        <nav class="admin-nav nav flex-column mt-2">
            <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link" href="ajouterProduit.php"><i class="bi bi-plus-circle me-2"></i>Produits</a>
            <a class="nav-link active" href="gestionCommandes.php"><i class="bi bi-box-seam me-2"></i>Commandes</a>
            <a class="nav-link" href="gestionUsers.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
            <hr style="border-color:rgba(240,98,146,.2);margin:8px 20px;">
            <a class="nav-link" href="../index.php"><i class="bi bi-house me-2"></i>Voir le site</a>
            <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
        </nav>
    </div>

    <!-- Contenu -->
    <div class="admin-content flex-grow-1">
        <h3 class="mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
            <i class="bi bi-box-seam me-2"></i>Gestion des commandes
        </h3>

        <?= $message ?>

        <!-- Mini stats -->
        <div class="row g-3 mb-4">
            <div class="col-sm-3">
                <div class="stat-card">
                    <div class="stat-label">Total</div>
                    <div class="stat-number"><?= $stats['total_commandes'] ?></div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="stat-card" style="border-left-color:#4caf50;">
                    <div class="stat-label">CA Total</div>
                    <div class="stat-number" style="color:#4caf50;font-size:1.4rem;"><?= number_format($stats['chiffre_affaires'] ?? 0, 0, ',', ' ') ?> dt</div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="stat-card" style="border-left-color:#ff9800;">
                    <div class="stat-label">En attente</div>
                    <div class="stat-number" style="color:#ff9800;"><?= $stats['en_attente'] ?></div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="stat-card" style="border-left-color:#2196f3;">
                    <div class="stat-label">Livrées</div>
                    <div class="stat-number" style="color:#2196f3;"><?= $stats['livrees'] ?></div>
                </div>
            </div>
        </div>

        <!-- Tableau commandes -->
        <div class="bg-white rounded-4 shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#ID</th>
                            <th class="py-3">Client</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Adresse</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Statut</th>
                            <th class="py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hasRows = false;
                        while ($cmd = $commandes->fetch(PDO::FETCH_ASSOC)):
                        $hasRows = true;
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
                            <td class="px-4 py-3 fw-bold">#<?= $cmd['id'] ?></td>
                            <td class="py-3">
                                <div class="fw-semibold"><?= htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($cmd['email']) ?></div>
                            </td>
                            <td class="py-3 fw-bold" style="color:#c2185b;"><?= number_format($cmd['total'], 2, ',', ' ') ?> dt</td>
                            <td class="py-3">
                                <div class="text-muted small" style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <?= htmlspecialchars($cmd['adresse_livraison']) ?>
                                </div>
                            </td>
                            <td class="py-3 small text-muted"><?= date('d/m/Y H:i', strtotime($cmd['created_at'])) ?></td>
                            <td class="py-3">
                                <span class="badge-statut <?= $badgeClass ?>"><?= ucfirst($cmd['statut']) ?></span>
                            </td>
                            <td class="py-3 text-center">
                                <!-- Changer statut -->
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <ul class="dropdown-menu shadow-sm">
                                        <li class="dropdown-header small text-muted">Changer le statut</li>
                                        <?php foreach (['en attente','confirmée','expédiée','livrée','annulée'] as $s): ?>
                                        <li>
                                            <a class="dropdown-item small" href="gestionCommandes.php?id=<?= $cmd['id'] ?>&statut=<?= urlencode($s) ?>">
                                                <?= ucfirst($s) ?>
                                            </a>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <a href="gestionCommandes.php?supprimer=<?= $cmd['id'] ?>"
                                   class="btn btn-sm btn-outline-danger btn-delete-confirm ms-1" title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (!$hasRows): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Aucune commande trouvée.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
