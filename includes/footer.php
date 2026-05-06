<!-- ══════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════ -->
<footer class="footer mt-5">
    <div class="container">
        <div class="row gy-4">

            <!-- À propos -->
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-brand"><i class="bi bi-flower1"></i> Make-Up Store</h5>
                <p class="footer-text">
                    Votre boutique beauté en ligne. Des produits de maquillage de qualité
                    professionnelle livrés directement chez vous.
                </p>
                <div class="social-icons mt-3">
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-tiktok"></i></a>
                    <a href="#"><i class="bi bi-pinterest"></i></a>
                </div>
            </div>

            <!-- Catégories -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Catégories</h6>
                <h6 class="footer-title">Catégories</h6>

                <ul class="footer-links">
                    <li>
                        <a href="<?= $base ?>produits.php?categorie=Rouge+à+Lèvres">
                            Rouge à Lèvres
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>produits.php?categorie=Fond+de+Teint">
                            Fond de Teint
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>produits.php?categorie=Mascara">
                            Mascara
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>produits.php?categorie=Palettes">
                            Palettes
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>produits.php?categorie=Blush">
                            Blush
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Liens utiles -->
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Mon compte</h6>
                <ul class="footer-links">
                    <li><a href="<?= $base ?>login.php">Se connecter</a></li>
                    <li><a href="<?= $base ?>register.php">S'inscrire</a></li>
                    <li><a href="<?= $base ?>commande.php">Mes commandes</a></li>
                    <li><a href="<?= $base ?>panier.php">Mon panier</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Contact & Livraison</h6>
                <ul class="footer-links">
                    <li><i class="bi bi-envelope-heart me-2"></i>eya ameni@makeup-store.com</li>
                    <li><i class="bi bi-telephone me-2"></i>+33 6 00 00 00 00</li>
                    <li><i class="bi bi-geo-alt me-2"></i>Tunis, Sfax</li>
                    <li><i class="bi bi-truck me-2"></i>Livraison gratuite dès 50dt</li>
                </ul>
            </div>

        </div>

        <hr class="footer-divider mt-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-copy mb-0">
                    © <?= date('Y') ?> <strong>Make-Up Store</strong> — Tous droits réservés
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="footer-copy mb-0">
                    <i class="bi bi-heart-fill text-pink"></i> Fait avec amour pour la beauté
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS personnalisé -->
<script src="<?= $base ?? '' ?>js/script.js"></script>

</body>
</html>
