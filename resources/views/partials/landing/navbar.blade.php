<header class="fixed top-0 left-0 right-0 z-50 glass-header bg-surface/80 backdrop-blur-md border-b border-outline-variant/30">
    <nav class="max-w-[1140px] mx-auto px-5 h-16 flex items-center justify-between">

        {{-- Logo --}}
        <a href="/" class="flex items-center gap-2 group">
            <img src="{{ asset('assets/icons/logo_aksaraloka.png') }}" alt="Logo" class="w-9 h-9 object-contain transition-transform duration-200 group-hover:scale-105">
            <span class="font-headline text-xl font-extrabold text-primary tracking-tight">Aksaraloka</span>
        </a>

        {{-- Desktop CTA --}}
        <div class="hidden md:flex items-center gap-3">
            <button type="button" data-theme-toggle
                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-outline-variant/40 text-on-surface hover:bg-surface-container-high transition-colors"
                    aria-label="Ganti tema gelap atau terang" title="Ganti tema">
                <i class="fa-solid fa-moon text-[16px]" data-theme-icon></i>
            </button>
            @auth
                <a href="{{ route('home') }}" class="px-5 py-2 bg-primary text-on-primary text-sm font-semibold rounded-xl tactile-button">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-primary hover:bg-primary/10 transition-all rounded-xl">Masuk</a>
                <a href="{{ route('register') }}" class="px-5 py-2 bg-primary text-on-primary text-sm font-semibold rounded-xl tactile-button">Daftar</a>
            @endauth
        </div>

        {{-- Mobile CTA --}}
        <div class="flex md:hidden items-center gap-2">
            <button type="button" data-theme-toggle
                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-outline-variant/40 text-on-surface hover:bg-surface-container-high transition-colors"
                    aria-label="Ganti tema gelap atau terang" title="Ganti tema">
                <i class="fa-solid fa-moon text-[16px]" data-theme-icon></i>
            </button>
            @auth
                <a href="{{ route('home') }}" class="px-4 py-1.5 bg-primary text-on-primary text-xs font-semibold rounded-lg">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-3 py-1.5 text-xs font-semibold text-primary border border-primary/30 rounded-lg">Masuk</a>
                <a href="{{ route('register') }}" class="px-3 py-1.5 bg-primary text-on-primary text-xs font-semibold rounded-lg">Daftar</a>
            @endauth
        </div>
    </nav>
</header>

@push('scripts')
<script>
    // Dark mode toggle
    (function initThemeToggle() {
        const toggles = document.querySelectorAll('[data-theme-toggle]');
        const icons = document.querySelectorAll('[data-theme-icon]');
        if (!toggles.length) return;

        function syncIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            icons.forEach((el) => {
                el.classList.toggle('fa-sun', isDark);
                el.classList.toggle('fa-moon', !isDark);
            });
            toggles.forEach((b) => {
                b.setAttribute('aria-pressed', String(isDark));
                b.setAttribute('title', isDark ? 'Ganti ke Light Mode' : 'Ganti ke Dark Mode');
            });
        }

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                syncIcons();
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark } }));
            });
        });

        syncIcons();
    })();
</script>
@endpush
