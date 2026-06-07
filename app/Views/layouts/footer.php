    </main>
    <footer class="bg-gray-100 border-t border-gray-200 dark:bg-[#111827] dark:border-gray-800 py-8 text-center text-sm text-gray-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                &copy; <?= date('Y') ?> <?= htmlspecialchars($settings['site_name'] ?? 'Netfie Hub') ?>. All rights reserved.
            </div>
            <div class="flex items-center space-x-4">
                <a href="<?= $basePath ?>/terms" class="hover:underline">Terms & Conditions</a>
                <span class="text-gray-700">|</span>
                <a href="<?= $basePath ?>/privacy" class="hover:underline">Privacy Policy</a>
            </div>
            <div>
                Developed by <a href="https://netfie.com" target="_blank" class="text-indigo-400 hover:underline font-medium">Netfie.com</a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5, jQuery and Core Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleDarkMode() {
            const doc = document.documentElement;
            if (doc.classList.contains('dark')) {
                doc.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                updateThemeIcons(false);
            } else {
                doc.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                updateThemeIcons(true);
            }
        }

        function updateThemeIcons(isDark) {
            const icon = document.getElementById('theme-icon');
            const iconMobile = document.getElementById('theme-icon-mobile');
            if (isDark) {
                if (icon) icon.className = 'fa-solid fa-sun text-lg';
                if (iconMobile) iconMobile.className = 'fa-solid fa-sun text-lg';
            } else {
                if (icon) icon.className = 'fa-solid fa-moon text-lg';
                if (iconMobile) iconMobile.className = 'fa-solid fa-moon text-lg';
            }
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Apply saved theme preference on page load
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
                updateThemeIcons(true);
            } else {
                document.documentElement.classList.remove('dark');
                updateThemeIcons(false);
            }
        })();
    </script>
</body>
</html>
