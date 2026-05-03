<?php
// ============================================================
//  profil.php  –  Profil utilisateur
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/User.php';

requireConnexion();

$user = new User();
$u    = $user->getUserById($_SESSION['user_id']);
$msg  = '';

// ── Modifier les infos ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_profil']))
{
    $user->id        = $_SESSION['user_id'];
    $user->nom       = trim(htmlspecialchars($_POST['nom']       ?? ''));
    $user->prenom    = trim(htmlspecialchars($_POST['prenom']    ?? ''));
    $user->telephone = trim(htmlspecialchars($_POST['telephone'] ?? ''));
    $user->adresse   = trim(htmlspecialchars($_POST['adresse']   ?? ''));
    $user->modifierProfil();

    $_SESSION['nom']    = $user->nom;
    $_SESSION['prenom'] = $user->prenom;
    $u = $user->getUserById($_SESSION['user_id']);
    $msg = '<div class="alert alert-success alert-auto"><i class="bi bi-check-circle me-2"></i>Profil mis à jour !</div>';
}

// ── Changer mot de passe ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_mdp']))
{
    $ancien = $_POST['ancien_mdp']   ?? '';
    $new1   = $_POST['nouveau_mdp']  ?? '';
    $new2   = $_POST['nouveau_mdp2'] ?? '';

    $uCheck = $user->getUserById($_SESSION['user_id']);

    if (!password_verify($ancien, $uCheck['mot_de_passe'])) {
        $msg = '<div class="alert alert-danger"><i class="bi bi-x-circle me-2"></i>Ancien mot de passe incorrect.</div>';
    } elseif (strlen($new1) < 6) {
        $msg = '<div class="alert alert-danger">Le nouveau mot de passe doit faire au moins 6 caractères.</div>';
    } elseif ($new1 !== $new2) {
        $msg = '<div class="alert alert-danger">Les nouveaux mots de passe ne correspondent pas.</div>';
    } else {
        $user->changerMotDePasse($_SESSION['user_id'], $new1);
        $msg = '<div class="alert alert-success alert-auto"><i class="bi bi-check-circle me-2"></i>Mot de passe changé !</div>';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-circle me-2"></i>Mon Profil</h1>
        <p class="text-muted mb-0">Gérez vos informations personnelles</p>
    </div>
</div>

<div class="container mb-5">
    <?= $msg ?>
    <div class="row g-4">

        <!-- ── Carte avatar ──────────────────────────────────── -->
        <div class="col-lg-3">
            <div class="bg-white rounded-4 shadow-sm p-4 text-center">
                <div class="mb-3" style="font-size:5rem;">👩</div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></h5>
                <p class="text-muted small mb-3"><?= htmlspecialchars($u['email']) ?></p>
                <span class="badge px-3 py-2 <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-pink-pale text-pink' ?>">
                    <?= $u['role'] === 'admin' ? '👑 Admin' : '💄 Cliente' ?>
                </span>
                <hr class="my-3">
                <p class="text-muted small mb-1"><i class="bi bi-calendar me-1"></i>Membre depuis</p>
                <p class="fw-semibold small"><?= date('d/m/Y', strtotime($u['created_at'])) ?></p>
                <a href="commande.php" class="btn btn-outline-pink btn-sm w-100 mt-2">
                    <i class="bi bi-box-seam me-1"></i>Mes commandes
                </a>
            </div>
        </div>

        <!-- ── Formulaires ───────────────────────────────────── -->
        <div class="col-lg-9">

            <!-- Infos personnelles -->
            <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
                    <i class="bi bi-pencil me-2"></i>Informations personnelles
                </h5>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($u['nom']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($u['prenom']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" disabled>
                            <small class="text-muted">L'email ne peut pas être modifié.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($u['telephone'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Adresse de livraison</label>
                            <textarea name="adresse" class="form-control" rows="2"><?= htmlspecialchars($u['adresse'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="modifier_profil" class="btn btn-pink px-4">
                                <i class="bi bi-save me-2"></i>Sauvegarder
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Changer mot de passe -->
            <div class="bg-white rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif;color:#c2185b;">
                    <i class="bi bi-shield-lock me-2"></i>Changer le mot de passe
                </h5>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Mot de passe actuel</label>
                            <input type="password" name="ancien_mdp" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="nouveau_mdp" class="form-control" placeholder="Min 6 caractères" required minlength="6">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirmer</label>
                            <input type="password" name="nouveau_mdp2" class="form-control" placeholder="Répéter" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="changer_mdp" class="btn btn-outline-pink px-4">
                                <i class="bi bi-key me-2"></i>Changer le mot de passe
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
