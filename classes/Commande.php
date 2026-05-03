<?php
// ============================================================
//  classes/Commande.php  –  Classe Commande
// ============================================================

class Commande
{
    public $id;
    public $user_id;
    public $total;
    public $adresse_livraison;
    public $statut;

    // ──────────────────────────────────────────
    //  Créer une commande + ses détails
    // ──────────────────────────────────────────
    function passerCommande($panier)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        // Insérer la commande principale
        $req = "INSERT INTO commandes (user_id, total, adresse_livraison)
                VALUES ('$this->user_id','$this->total','$this->adresse_livraison')";
        $pdo->exec($req) or print_r($pdo->errorInfo());

        $commande_id = $pdo->lastInsertId();

        // Insérer chaque ligne du panier
        foreach ($panier as $item)
        {
            $produit_id   = $item['id'];
            $quantite     = $item['quantite'];
            $prix_unitaire = $item['prix'];

            $req2 = "INSERT INTO commande_details (commande_id, produit_id, quantite, prix_unitaire)
                     VALUES ('$commande_id','$produit_id','$quantite','$prix_unitaire')";
            $pdo->exec($req2) or print_r($pdo->errorInfo());

            // Diminuer le stock
            $req3 = "UPDATE produits SET stock = stock - '$quantite' WHERE id='$produit_id'";
            $pdo->exec($req3) or print_r($pdo->errorInfo());
        }

        return $commande_id;
    }

    // ──────────────────────────────────────────
    //  Commandes d'un utilisateur
    // ──────────────────────────────────────────
    function commandesByUser($user_id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM commandes WHERE user_id='$user_id' ORDER BY created_at DESC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Détails d'une commande
    // ──────────────────────────────────────────
    function detailsCommande($commande_id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT cd.*, p.nom, p.image
                FROM commande_details cd
                JOIN produits p ON cd.produit_id = p.id
                WHERE cd.commande_id='$commande_id'";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Toutes les commandes (admin)
    // ──────────────────────────────────────────
    function toutesLesCommandes()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT c.*, u.nom, u.prenom, u.email
                FROM commandes c
                JOIN users u ON c.user_id = u.id
                ORDER BY c.created_at DESC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Changer le statut d'une commande (admin)
    // ──────────────────────────────────────────
    function changerStatut($commande_id, $statut)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "UPDATE commandes SET statut='$statut' WHERE id='$commande_id'";
        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Supprimer une commande (admin)
    // ──────────────────────────────────────────
    function supprimerCommande($id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "DELETE FROM commandes WHERE id='$id'";
        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Statistiques (admin dashboard)
    // ──────────────────────────────────────────
    function statsCommandes()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT
                    COUNT(*) as total_commandes,
                    SUM(total) as chiffre_affaires,
                    COUNT(CASE WHEN statut='en attente' THEN 1 END) as en_attente,
                    COUNT(CASE WHEN statut='livrée' THEN 1 END) as livrees
                FROM commandes";
        $res = $pdo->query($req)->fetch(PDO::FETCH_ASSOC);

        return $res;
    }
}
?>
