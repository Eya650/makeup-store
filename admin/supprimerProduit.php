<?php
// ============================================================
//  admin/supprimerProduit.php  –  Supprimer un produit
// ============================================================
require_once '../includes/session.php';
require_once '../classes/pdo.php';
require_once '../classes/Produit.php';

requireAdmin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ajouterProduit.php');
    exit();
}

$produit = new Produit();
$p = $produit->getProduitById((int)$_GET['id']);

if ($p) {
    // Supprimer l'image si elle n'est pas l'image par défaut
    if ($p['image'] !== 'default.jpg' && file_exists('../images/' . $p['image'])) {
        unlink('../images/' . $p['image']);
    }
    $produit->supprimerProduit((int)$_GET['id']);
}

header('Location: ajouterProduit.php?deleted=1');
exit();
?>
