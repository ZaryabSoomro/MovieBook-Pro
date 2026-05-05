</main>

<footer class="bg-black text-light pt-5 pb-3 border-top border-secondary mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h3 class="fw-bold text-uppercase mb-3"><i class="fas fa-film text-warning me-2"></i>MovieBook Pro</h3>
                <p class="text-secondary">Your premium destination for the latest movies and seamless booking experiences. Watch the best, book with the best.</p>
            </div>
            <div class="col-md-4">
                <h4 class="text-white mb-3 border-start border-warning border-4 ps-3">Quick Links</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>" class="text-secondary text-decoration-none hover-warning">Home</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>#movies" class="text-secondary text-decoration-none hover-warning">Movies</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>pages/about.php" class="text-secondary text-decoration-none hover-warning">About Us</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>pages/contact.php" class="text-secondary text-decoration-none hover-warning">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h4 class="text-white mb-3 border-start border-warning border-4 ps-3">Connect With Us</h4>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-secondary btn-sm rounded-circle social-icon"><i class="fab fa-youtube"></i></a>
                </div>
                <div class="mt-4">
                    <p class="text-secondary mb-1"><i class="fas fa-envelope text-warning me-2"></i> support@moviebookpro.com</p>
                    <p class="text-secondary mb-0"><i class="fas fa-phone text-warning me-2"></i> +92 331-9034567</p>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-secondary mb-0">&copy; <?php echo date("Y"); ?> MovieBook Pro. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="text-secondary mb-0 small">Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </div>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap');

footer {
    font-family: 'Outfit', sans-serif !important;
}

footer h3 {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 3px;
    font-size: 1.6rem;
}

footer h4 {
    font-family: 'Bebas Neue', sans-serif !important;
    letter-spacing: 2px;
    font-size: 1.2rem;
}

footer p, footer a, footer li {
    font-family: 'Outfit', sans-serif !important;
    font-weight: 300;
    font-size: 0.88rem;
}

footer a:hover {
    color: #FFB400 !important;
    transition: color 0.2s ease;
}

footer .social-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
    font-size: 0.8rem;
}

footer .social-icon:hover {
    background: #FFB400 !important;
    border-color: #FFB400 !important;
    color: #000 !important;
    transform: translateY(-3px);
}

footer .text-secondary {
    color: rgba(255,255,255,0.4) !important;
}

footer hr {
    border-color: rgba(255,255,255,0.08) !important;
}

footer p small, footer .small {
    font-size: 0.78rem !important;
    letter-spacing: 0.3px;
}
</style>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
</body>
</html>
