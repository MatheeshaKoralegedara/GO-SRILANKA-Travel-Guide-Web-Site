<?php
/* Page end: footer and scripts. Uses $page['js'] from header.php. */
?>
<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> GO SRILANKA. All rights reserved.</p>
</footer>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
<?php foreach ($page['js'] as $script): ?>
    <script src="<?= e(asset('assets/js/' . $script . '.js')) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
