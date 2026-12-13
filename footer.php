<?php
/**
 * Bottom of every page: footer and JavaScript files.
 *
 * @var string[] $scripts Extra JavaScript files for this page (from assets/js/pages/)
 */
?>
</main>

<footer class="site-footer mt-auto">
    <div class="container py-4">
        <div class="row gy-4 align-items-center">
            <div class="col-md-7">
                <a class="footer-brand" href="<?= e(url('/index.php')) ?>">AUTO<span>CARE</span></a>
                <p class="mb-0 small">Your Vehicle, Our Responsibility.</p>
            </div>
            <div class="col-md-5 text-md-end">
                <div class="footer-links mb-2">
                    <a href="<?= e(url('/about.php')) ?>">About</a>
                    <a href="<?= e(url('/services.php')) ?>">Services</a>
                    <a href="<?= e(url('/contact.php')) ?>">Contact</a>
                </div>
                <span class="small">&copy; <?= e(date('Y')) ?> AUTOCARE. All rights reserved.</span>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JavaScript (navbar menu, closing alerts) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<!-- Shared AUTOCARE JavaScript -->
<script src="<?= e(asset('js/app.js')) ?>"></script>

<!-- JavaScript for this page only -->
<?php foreach ($scripts as $script): ?>
    <script src="<?= e(asset('js/pages/' . $script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
