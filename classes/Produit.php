<?php
// ============================================================
//  classes/Produit.php  –  Classe Produit (CRUD complet)
// ============================================================

class Produit
{
    public $id;
    public $nom;
    public $description;
    public $prix;
    public $image;
    public $categorie;
    public $stock;

    // ──────────────────────────────────────────
    //  Ajouter un produit
    // ──────────────────────────────────────────
    function ajouterProduit()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "INSERT INTO produits (nom, description, prix, image, categorie, stock)
                VALUES ('$this->nom','$this->description','$this->prix',
                        '$this->image','$this->categorie','$this->stock')";

        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Lister tous les produits
    // ──────────────────────────────────────────
    function listeProduits()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM produits ORDER BY created_at DESC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Lister produits par catégorie
    // ──────────────────────────────────────────
    function produitsByCategorie($categorie)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM produits WHERE categorie='$categorie' ORDER BY nom ASC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Rechercher des produits
    // ──────────────────────────────────────────
    function rechercherProduits($mot)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM produits
                WHERE nom LIKE '%$mot%' OR description LIKE '%$mot%' OR categorie LIKE '%$mot%'
                ORDER BY nom ASC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Obtenir un produit par son ID
    // ──────────────────────────────────────────
    function getProduitById($id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM produits WHERE id='$id'";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res->fetch(PDO::FETCH_ASSOC);
    }

    // ──────────────────────────────────────────
    //  Modifier un produit
    // ──────────────────────────────────────────
    function modifierProduit()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "UPDATE produits
                SET nom='$this->nom', description='$this->description',
                    prix='$this->prix', image='$this->image',
                    categorie='$this->categorie', stock='$this->stock'
                WHERE id='$this->id'";

        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Supprimer un produit
    // ──────────────────────────────────────────
    function supprimerProduit($id)
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "DELETE FROM produits WHERE id='$id'";
        $pdo->exec($req) or print_r($pdo->errorInfo());
    }

    // ──────────────────────────────────────────
    //  Lister les catégories distinctes
    // ──────────────────────────────────────────
    function listeCategories()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT DISTINCT categorie FROM produits ORDER BY categorie ASC";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Pagination : compter les produits
    // ──────────────────────────────────────────
    function compterProduits($categorie = '', $recherche = '')
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $where = "WHERE 1=1";
        if ($categorie != '')  $where .= " AND categorie='$categorie'";
        if ($recherche != '')  $where .= " AND (nom LIKE '%$recherche%' OR description LIKE '%$recherche%')";

        $req = "SELECT COUNT(*) as total FROM produits $where";
        $res = $pdo->query($req)->fetch(PDO::FETCH_ASSOC);

        return $res['total'];
    }

    // ──────────────────────────────────────────
    //  Pagination : produits par page
    // ──────────────────────────────────────────
    function produitsParPage($debut, $limite, $categorie = '', $recherche = '')
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $where = "WHERE 1=1";
        if ($categorie != '') $where .= " AND categorie='$categorie'";
        if ($recherche != '') $where .= " AND (nom LIKE '%$recherche%' OR description LIKE '%$recherche%')";

        $req = "SELECT * FROM produits $where ORDER BY created_at DESC LIMIT $debut, $limite";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }

    // ──────────────────────────────────────────
    //  Produits en vedette (les 8 premiers)
    // ──────────────────────────────────────────
    function produitsEnVedette()
    {
        require_once('pdo.php');
        $cnx = new connexion();
        $pdo = $cnx->CNXbase();

        $req = "SELECT * FROM produits ORDER BY created_at DESC LIMIT 8";
        $res = $pdo->query($req) or print_r($pdo->errorInfo());

        return $res;
    }
}
?>
