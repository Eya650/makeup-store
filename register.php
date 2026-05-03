<?php
// ============================================================
//  register.php  –  Page d'inscription
// ============================================================
require_once 'includes/session.php';
require_once 'classes/pdo.php';
require_once 'classes/User.php';

if (estConnecte()) {
    header('Location: index.php');
    exit();
}

$erreur  = '';
$succes  = '';

// ── Traitement inscription ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $nom       = trim(htmlspecialchars($_POST['nom']        ?? ''));
    $prenom    = trim(htmlspecialchars($_POST['prenom']     ?? ''));
    $email     = trim($_POST['email']                       ?? '');
    $mdp       = $_POST['mot_de_passe']                     ?? '';
    $mdp2      = $_POST['mot_de_passe2']                    ?? '';
    $telephone = trim(htmlspecialchars($_POST['telephone']  ?? ''));
    $adresse   = trim(htmlspecialchars($_POST['adresse']    ?? ''));

    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif (strlen($mdp) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($mdp !== $mdp2) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        $user = new User();
        if ($user->emailExiste($email)) {
            $erreur = 'Cette adresse email est déjà utilisée.';
        } else {
            $user->nom          = $nom;
            $user->prenom       = $prenom;
            $user->email        = $email;
            $user->mot_de_passe = $mdp;
            $user->telephone    = $telephone;
            $user->adresse      = $adresse;
            $user->inscrireUser();

            $succes = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="min-vh-100 d-flex align-items-center justify-content-center py-5" style="background:linear-gradient(135deg,#fce4ec,#f8bbd9);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="text-center mb-4">
                    <div style="font-size:3rem;">✨</div>
                    <h2 style="font-family:'Playfair Display',serif;color:#c2185b;">Créer un compte</h2>
                    <p class="text-muted">Rejoignez la communauté Make-Up Store</p>
                </div>

                <div class="form-card mx-auto" style="max-width:520px;">

                    <?php if ($erreur): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 alert-auto">
                        <i class="bi bi-exclamation-triangle-fill"></i><?= $erreur ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($succes): ?>
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <?= $succes ?>
                        <a href="login.php" class="ms-auto btn btn-sm btn-pink">Se connecter →</a>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Nom *</label>
                                <input type="text" name="nom" class="form-control"
                                       placeholder="Dupont"
                                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Prénom *</label>
                                <input type="text" name="prenom" class="form-control"
                                       placeholder="Marie"
                                       value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label"><i class="bi bi-envelope me-1"></i>Email *</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="marie@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-telephone me-1"></i>Téléphone</label>
                            <input type="tel" name="telephone" class="form-control"
                                   placeholder="06 00 00 00 00"
                                   value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-geo-alt me-1"></i>Adresse</label>
                            <textarea name="adresse" class="form-control" rows="2"
                                      placeholder="Numéro, rue, code postal, ville"><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-lock me-1"></i>Mot de passe * (min 6 caractères)</label>
                            <input type="password" name="mot_de_passe" class="form-control"
                                   placeholder="••••••••" required minlength="6">
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-lock-fill me-1"></i>Confirmer le mot de passe *</label>
                            <input type="password" name="mot_de_passe2" class="form-control"
                                   placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-pink w-100 py-3 fw-semibold">
                            <i class="bi bi-person-plus me-2"></i>Créer mon compte
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center mb-0">
                        Déjà un compte ?
                        <a href="login.php" class="text-pink fw-semibold">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
