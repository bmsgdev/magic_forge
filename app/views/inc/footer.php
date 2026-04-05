    <?php if(MENU_LAYOUT === 'side'): ?>
        </div> <!-- End of #content from header -->
    </div> <!-- End of .wrapper from header -->
    <?php endif; ?>

    <?php if(SHOW_FOOTER): ?>
        <footer class="footer mt-auto py-4">
            <div class="container text-center">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?> - Tous droits réservés.</p>
                <div class="mt-2 small opacity-50">
                    <a href="#" class="text-white-50 me-3 text-decoration-none">Confidentialité</a>
                    <a href="#" class="text-white-50 text-decoration-none">Aide</a>
                </div>
            </div>
        </footer>
    <?php endif; ?>

    <!-- Bootstrap 5 Bundle with Popper (Local) -->
    <script src="<?php echo BASE_URL; ?>/js/bootstrap.bundle.min.js"></script>
    <script>
    // Sidebar toggle for mobile
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebarCollapse');
        const sidebar = document.getElementById('sidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('active');
            });
        }
    });
    </script>
</body>
</html>
