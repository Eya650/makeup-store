<?php
// ============================================================
//  admin/gestionUsers.php  –  Gestion des utilisateurs
// ============================================================
require_once '../includes/session.php';
require_once '../classes/pdo.php';
require_once '../classes/User.php';

requireAdmin();

$user    = new User();
$message = '';

// ── Supprimer un utilisateur ───────────────────────────────
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer']))
{
    $id = (int)$_GET['supprimer'];
    if ($id !== $_SESSION['user_id']) { // Ne pas se supprimer soi-même
        $user->supprimerUser($id);
        $message = '<div class="alert alert-info alert-auto">Utilisateur supprimé.</div>';
    } else {
        $message = '<div class="alert alert-danger alert-auto">Vous ne pouvez pas supprimer votre propre compte.</div>';
    }
}

$users = $user->listeUsers();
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
            <a class="nav-link" href="ajouterProduit.php"><i class="bi bi-plus-circle me-2"></i>Produits</a>
            <a class="nav-link" href="gestionCommandes.php"><i class="bi bi-box-seam me-2"></i>Commandes</a>
            <a class="nav-link active" href="gestionUsers.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
            <hr style="border-color:rgba(240,98,146,.2);margin:8px 20px;">
            <a class="nav-link" href="../index.php"><i class="bi bi-house me-2"></i>Voir le site</a>
            <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
        </nav>
    </div>

    <!-- Contenu -->
    <div class="admin-content flex-grow-1">
        <h3 class="mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
            <i class="bi bi-people me-2"></i>Gestion des utilisateurs
        </h3>

        <?= $message ?>

        <div class="bg-white rounded-4 shadow-sm overflow-hidden">
            <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                <h6 class="fw-bold mb-0">Liste des membres</h6>
                <a href="../register.php" target="_blank" class="btn btn-sm btn-pink">
                    <i class="bi bi-person-plus me-1"></i>Ajouter un compte
                </a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="py-3">Nom complet</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Téléphone</th>
                            <th class="py-3">Rôle</th>
                            <th class="py-3">Inscrit le</th>
                            <th class="py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hasRows = false;
                        while ($u = $users->fetch(PDO::FETCH_ASSOC)):
                        $hasRows = true;
                        ?>
                        <tr class="<?= $u['id'] == $_SESSION['user_id'] ? 'table-warning' : '' ?>">
                            <td class="px-4 py-3 text-muted"><?= $u['id'] ?></td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-pink-pale d-flex align-items-center justify-content-center fw-bold"
                                         style="width:36px;height:36px;color:#c2185b;font-size:.85rem;">
                                        <?= strtoupper(substr($u['prenom'], 0, 1) . substr($u['nom'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></div>
                                        <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                        <div class="text-muted small">Vous</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($u['telephone'] ?? '—') ?></td>
                            <td class="py-3">
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge px-3 py-2" style="background:#fde4ec;color:#c2185b;font-size:.8rem;">👑 Admin</span>
                                <?php else: ?>
                                    <span class="badge px-3 py-2" style="background:#e8f5e9;color:#388e3c;font-size:.8rem;">💄 Client</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 small text-muted"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td class="py-3 text-center">
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <a href="gestionUsers.php?supprimer=<?= $u['id'] ?>"
                                   class="btn btn-sm btn-outline-danger btn-delete-confirm" title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (!$hasRows): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Aucun utilisateur.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Note -->
        <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Note :</strong> La ligne en jaune représente votre propre compte.
            Il est impossible de supprimer votre propre compte depuis ce panneau.
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
