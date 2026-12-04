<?php
/**
 * Common Page Footer and Bottom Navigation Include
 */
?>
        </div>
    </main>

    <footer class="app-footer">
        <div class="container">
            <p><?php echo e(APP_NAME); ?> &bull; <?php echo e(APP_SUBTITLE); ?> &bull; Diploma Final Year Project (v<?php echo e(APP_VERSION); ?>)</p>
        </div>
    </footer>

    <?php require __DIR__ . DIRECTORY_SEPARATOR . 'nav.php'; ?>

    <script src="assets/js/app.js"></script>
</body>
</html>
