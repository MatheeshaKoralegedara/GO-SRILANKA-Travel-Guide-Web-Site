<?php
/* Page end: footer and scripts. Uses $page['js'] from header.php. */
$contact = contact_info();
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
                    <?php if ($contact['phone'] !== ''): ?><li><a href="<?= e(phone_href($contact['phone'])) ?>"><?= e($contact['phone']) ?></a></li><?php endif; ?>
                    <?php if ($contact['email'] !== ''): ?><li><a href="mailto:<?= e($contact['email']) ?>"><?= e($contact['email']) ?></a></li><?php endif; ?>
                    <?php if ($contact['hours'] !== ''): ?><li><?= e($contact['hours']) ?></li><?php endif; ?>
                </ul>
            </div>
        </div>
        <?php if (is_demo()): ?>
            <p class="site-footer__bottom">
                GO SRILANKA is a student portfolio project, not a real travel agency.
                <?php if (!empty(app_config()['project_url'])): ?>
                    <a href="<?= e(app_config()['project_url']) ?>">See the source code on GitHub</a>.
                <?php endif; ?>
            </p>
        <?php else: ?>
            <p class="site-footer__bottom">&copy; <?= date('Y') ?> GO SRILANKA. All rights reserved.</p>
        <?php endif; ?>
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
