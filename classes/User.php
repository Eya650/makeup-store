<?php
// ============================================================
//  classes/User.php  –  Classe User (authentification & profil)
// ============================================================

class User
{
    public $id;
    public $nom;
    public $prenom;
    public $email;
    public $mot_de_passe;
    public $telephone;
    public $adresse;
    public $role;

    // ──────────────────────────────────────────
    //  Inscription d'un nouvel utilisateur
    // ──────────────────────────────────────────
    function inscrireUser()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $mdp_hash = password_hash($this->mot_de_passe, PASSWORD_DEFAULT);

        $req = "INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, adresse)
                VALUES ('$this->nom','$this->prenom','$this->email',
                        '$mdp_hash','$this->telephone','$this->adresse')";

        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Vérifier si l'email existe déjà
    // ──────────────────────────────────────────
    function emailExiste($email)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT COUNT(*) as nb FROM users WHERE email='$email'";
        $res = $pdo->query($req)->fetch(PDO::FETCH_ASSOC);

        return $res['nb'] > 0;
    }

    // ──────────────────────────────────────────
    //  Connexion : récupérer l'utilisateur par email
    // ──────────────────────────────────────────
    function getUserByEmail($email)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM users WHERE email='$email'";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res->fetch(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────
    //  Obtenir un utilisateur par ID
    // ──────────────────────────────────────────
    function getUserById($id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM users WHERE id='$id'";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res->fetch(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────
    //  Mettre à jour le profil
    // ──────────────────────────────────────────
    function modifierProfil()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "UPDATE users
                SET nom='$this->nom', prenom='$this->prenom',
                    telephone='$this->telephone', adresse='$this->adresse'
                WHERE id='$this->id'";

        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Changer le mot de passe
    // ──────────────────────────────────────────
    function changerMotDePasse($id, $nouveau_mdp)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $mdp_hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
        $req = "UPDATE users SET mot_de_passe='$mdp_hash' WHERE id='$id'";

        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Lister tous les utilisateurs (admin)
    // ──────────────────────────────────────────
    function listeUsers()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT id, nom, prenom, email, telephone, role, created_at
                FROM users ORDER BY created_at DESC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Supprimer un utilisateur (admin)
    // ──────────────────────────────────────────
    function supprimerUser($id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "DELETE FROM users WHERE id='$id'";
        $pdo->exec($req) or print_r($pdo->errorInfo());
    }
}
?>
