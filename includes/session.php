<?php
// ============================================================
//  includes/session.php  –  Démarrage session & helpers
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Vérifier si connecté ──────────────────────────────────
function estConnecte()
{
    return isset($_SESSION['user_id']);
}

// ── Vérifier si admin ────────────────────────────────────
function estAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// ── Protéger une page (user connecté requis) ─────────────
function requireConnexion()
{
    if (!estConnecte()) {
        header('Location: ../login.php?msg=connexion_requise');
        exit();
    }
}

// ── Protéger une page admin ──────────────────────────────
function requireAdmin()
{
    if (!estAdmin()) {
        header('Location: ../index.php');
        exit();
    }
}

// ── Nombre d'articles dans le panier ─────────────────────
function nombreArticlesPanier()
{
    if (!isset($_SESSION['panier'])) return 0;
    $total = 0;
    foreach ($_SESSION['panier'] as $item) {
        $total += $item['quantite'];
    }
    return $total;
}

// ── Ajouter au panier ─────────────────────────────────────
function ajouterAuPanier($id, $nom, $prix, $image, $quantite = 1)
{
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]['quantite'] += $quantite;
    } else {
        $_SESSION['panier'][$id] = [
            'id'       => $id,
            'nom'      => $nom,
            'prix'     => $prix,
            'image'    => $image,
            'quantite' => $quantite
        ];
    }
}

// ── Total du panier ───────────────────────────────────────
function totalPanier()
{
    if (!isset($_SESSION['panier'])) return 0;
    $total = 0;
    foreach ($_SESSION['panier'] as $item) {
        $total += $item['prix'] * $item['quantite'];
    }
    return round($total, 2);
}
?>
