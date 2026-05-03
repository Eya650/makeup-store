// ============================================================
//  js/script.js  –  Make-Up Store
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ── Mise à jour quantité panier (input +/- ) ──────────
    document.querySelectorAll('.qty-input').forEach(function (input) {
        input.addEventListener('change', function () {
            if (parseInt(this.value) < 1) this.value = 1;
        });
    });

    // ── Confirmation suppression ──────────────────────────
    document.querySelectorAll('.btn-delete-confirm').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });

    // ── Alerte auto-dismiss ───────────────────────────────
    document.querySelectorAll('.alert-auto').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 3500);
    });

    // ── Tooltip Bootstrap ─────────────────────────────────
    var tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // ── Aperçu image lors de l'upload ────────────────────
    var imgInput = document.getElementById('imageInput');
    if (imgInput) {
        imgInput.addEventListener('change', function () {
            var preview = document.getElementById('imagePreview');
            if (preview && this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // ── Scroll to top bouton ──────────────────────────────
    var scrollBtn = document.getElementById('scrollTopBtn');
    if (scrollBtn) {
        window.addEventListener('scroll', function () {
            scrollBtn.style.display = window.scrollY > 300 ? 'flex' : 'none';
        });
        scrollBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── Filtre catégorie dynamique (produits.php) ─────────
    var catSelect = document.getElementById('catSelect');
    if (catSelect) {
        catSelect.addEventListener('change', function () {
            var url = new URL(window.location.href);
            if (this.value) {
                url.searchParams.set('categorie', this.value);
            } else {
                url.searchParams.delete('categorie');
            }
            url.searchParams.delete('page');
            window.location.href = url.toString();
        });
    }

});
