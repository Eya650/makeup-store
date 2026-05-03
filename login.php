<?php
// ============================================================
//  login.php  –  Page de connexion
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/User.php';

// Déjà connecté → rediriger
if (estConnecte()) {
    header('Location: index.php');
    exit();
}

$erreur  = '';
$redirect = $_GET['redirect'] ?? 'index.php';

// ── Traitement connexion ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $email = trim($_POST['email'] ?? '');
    $mdp   = trim($_POST['mot_de_passe'] ?? '');

    if (empty($email) || empty($mdp)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $user = new User();
        $u    = $user->getUserByEmail($email);

        if ($u && password_verify($mdp, $u['mot_de_passe'])) {
            // Ouvrir la session
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['nom']     = $u['nom'];
            $_SESSION['prenom']  = $u['prenom'];
            $_SESSION['email']   = $u['email'];
            $_SESSION['role']    = $u['role'];

            header('Location: ' . $redirect);
            exit();
        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#fce4ec,#f8bbd9);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <!-- Logo -->
                <div class="text-center mb-4">
                    <div style="font-size:3.5rem;">💄</div>
                    <h2 style="font-family:'Playfair Display',serif;color:#c2185b;">Make-Up Store</h2>
                    <p class="text-muted">Connexion à votre compte</p>
                </div>

                <div class="form-card mx-auto">

                    <?php if ($erreur): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 alert-auto">
                        <i class="bi bi-exclamation-triangle-fill"></i><?= $erreur ?>
                    </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'connexion_requise'): ?>
                    <div class="alert alert-info alert-auto">
                        <i class="bi bi-info-circle me-2"></i>Veuillez vous connecter pour continuer.
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-envelope me-1"></i>Adresse email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="exemple@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-lock me-1"></i>Mot de passe</label>
                            <div class="input-group">
                                <input type="password" name="mot_de_passe" id="mdp" class="form-control"
                                       placeholder="Votre mot de passe" required>
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="let i=document.getElementById('mdp');i.type=i.type==='password'?'text':'password'">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-pink w-100 py-3 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center mb-0">
                        Pas encore de compte ?
                        <a href="register.php" class="text-pink fw-semibold">Créer un compte</a>
                    </p>

                    <!-- Infos de démo -->
                    <div class="mt-4 p-3 bg-pink-pale rounded-3 small">
                        <strong>🔑 Comptes de démo :</strong><br>
                        Admin : <code>admin@makeup-store.com</code><br>
                        User  : <code>sophie@email.com</code><br>
                        Mot de passe : <code>password</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
