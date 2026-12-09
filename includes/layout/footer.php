<?php
/* Page end: footer and scripts. Uses $page['js'] from header.php. */
?>
<footer class="site-footer" id="contact-info">
    <div class="container">
        <div class="site-footer__grid">
            <div>
                <p class="site-footer__brand">GO SRILANKA</p>
                <p>A travel guide to Sri Lanka’s cities, coasts and hill country.</p>
            </div>
            <div>
                <h2>Explore</h2>
                <ul>
                    <li><a href="destination.php">Destinations</a></li>
                    <li><a href="booknow.php">Plan a trip</a></li>
                    <li><a href="contact.php">Contact us</a></li>
                </ul>
            </div>
            <div>
                <h2>Contact</h2>
                <ul>
                    <li><a href="tel:+94774000022">+94 77 400 0022</a></li>
                    <li><a href="mailto:info@gosrilanka.com">info@gosrilanka.com</a></li>
                    <li>Mon – Fri, 9 AM – 5 PM</li>
                </ul>
            </div>
        </div>
        <p class="site-footer__bottom">&copy; <?= date('Y') ?> GO SRILANKA. All rights reserved.</p>
    </div>
</footer>

<?php foreach ($page['cdn']['js'] as [$url, $integrity]): ?>
    <script src="<?= e($url) ?>" integrity="<?= e($integrity) ?>" crossorigin="anonymous" defer></script>
<?php endforeach; ?>
<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
<?php foreach ($page['js'] as $script): ?>
    <script src="<?= e(asset('assets/js/' . $script . '.js')) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
