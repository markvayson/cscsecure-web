</main> <!-- Closes main container -->

    <footer class="mt-auto border-t border-[#1E293B] bg-[#0F172A]/90 backdrop-blur-sm py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#94A3B8]">
            <div class="flex items-center space-x-2">
                <span class="font-semibold text-[#F1F5F9]">Comtech Systems Computer</span>
                <span>&bull;</span>
                <span>&copy; <?= date('Y') ?> All rights reserved.</span>
            </div>
            <div class="flex items-center space-x-6">
                <a href="https://github.com/markvayson/" target="_blank" rel="noopener noreferrer" class="hover:text-[#389DED] transition-colors">GitHub Repository</a>
                <a href="/tools" class="hover:text-[#389DED] transition-colors">Tools</a>
            </div>
        </div>
    </footer>
    <script>
    (() => {
        const items = document.querySelectorAll('.reveal');
        if (!items.length) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            items.forEach(el => el.classList.add('is-visible'));
            return;
        }
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
        items.forEach(el => obs.observe(el));
    })();
    </script>
</body>
</html>