    </main>
    <footer class="site-footer">
        <div class="container">&copy; <?= date('Y') ?> Real Estate Listing Platform</div>
    </footer>
    <?php if (!empty($pageJs)): ?>
    <script src="<?= e($baseUrl ?? '') ?>assets/js/<?= e($pageJs) ?>"></script>
    <?php endif; ?>
</body>
</html>
