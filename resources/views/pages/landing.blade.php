@extends('layouts.landing')

@section('title', 'Lestarikan Budaya, Kuasai Aksara Jawa')

@section('content')
<main class="pt-16">

    {{-- ═══════════════════════════════════════
         HERO SECTION
    ═══════════════════════════════════════ --}}
    <section id="heroSection" class="relative overflow-hidden pt-0 pb-10 md:pb-0 md:min-h-[calc(100svh-4rem)] flex items-center">
        {{-- Interactive hover Aksara Jawa background --}}
        <canvas id="heroAksaraBg" class="absolute inset-0 w-full h-full pointer-events-none z-0" aria-hidden="true"></canvas>

        {{-- Decorative bg blobs --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
            <div class="absolute -top-20 -right-20 w-80 h-80 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 w-60 h-60 bg-secondary/5 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-[1140px] w-full mx-auto px-5 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center">
            {{-- Text --}}
            <div data-parallax-text class="z-10 text-center md:text-left pt-8 md:pt-0">
                <h1 class="font-headline text-[2.4rem] sm:text-5xl md:text-[3.5rem] text-primary mb-4 leading-[1.1] font-bold">
                    Lestarikan Budaya,<br>Kuasai Aksara Jawa
                </h1>
                <p class="text-base sm:text-lg text-on-surface-variant mb-8 max-w-lg mx-auto md:mx-0">
                    Platform belajar interaktif yang menggabungkan warisan leluhur dengan teknologi gamifikasi modern. Mulailah perjalananmu menguasai Hanacaraka hari ini.
                </p>
                <div class="flex flex-col sm:flex-row gap-3.5 justify-center md:justify-start">
                    <a id="heroCtaBtn" href="{{ route('register') }}"
                       class="px-8 py-3.5 bg-primary text-on-primary text-[15px] font-semibold tracking-[0.01em] rounded-xl tactile-button inline-flex items-center justify-center hover:brightness-110 hover:-translate-y-0.5 active:scale-[0.98] transition-all duration-200">
                        Mulai Belajar Gratis
                    </a>
                    <a href="https://www.youtube.com/watch?v=wIwWfmdIVUE&list=RDwIwWfmdIVUE&start_radio=1"
                       target="_blank" rel="noopener noreferrer"
                       class="px-7 py-3.5 bg-surface/80 backdrop-blur-sm border border-outline-variant/70 text-on-surface text-[15px] font-medium tracking-[0.01em] rounded-xl hover:bg-surface-container-high hover:border-primary/40 active:scale-[0.98] transition-all duration-200 inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[19px] text-primary">play_circle</span>
                        Lihat Demo
                    </a>
                </div>
            </div>

            {{-- Hero Image --}}
            <div data-parallax-media class="z-10 flex justify-center md:justify-end self-start md:self-stretch">
                <img alt="AksaraLoka Illustration"
                     class="w-full max-w-[320px] sm:max-w-[420px] md:max-w-full md:max-h-[calc(100svh-4rem)] object-contain object-top drop-shadow-xl"
                     src="{{ asset('assets/background/bg_awal.png') }}"/>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════
         STATS SECTION
    ═══════════════════════════════════════ --}}
    <section class="py-8 md:py-12 bg-surface-container-low">
        <div class="max-w-[1140px] mx-auto px-5">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                <div data-reveal="up" data-reveal-delay="0" class="p-5 bg-white dark:bg-[#1f1b18] rounded-2xl tactile-card text-center border border-outline-variant/20 shadow-sm">
                    <h3 class="font-headline text-2xl text-primary mb-1">5+</h3>
                    <p class="text-xs font-semibold text-on-surface-variant">Tingkatan Materi</p>
                </div>
                <div data-reveal="up" data-reveal-delay="80" class="p-5 bg-white dark:bg-[#1f1b18] rounded-2xl tactile-card text-center border border-outline-variant/20 shadow-sm">
                    <h3 class="font-headline text-2xl text-secondary mb-1">Puluhan</h3>
                    <p class="text-xs font-semibold text-on-surface-variant">Modul Belajar</p>
                </div>
                <div data-reveal="up" data-reveal-delay="160" class="p-5 bg-white dark:bg-[#1f1b18] rounded-2xl tactile-card text-center border border-outline-variant/20 shadow-sm">
                    <h3 class="font-headline text-2xl text-tertiary mb-1">Ratusan</h3>
                    <p class="text-xs font-semibold text-on-surface-variant">Kamus Kosakata</p>
                </div>
                <div data-reveal="up" data-reveal-delay="240" class="p-5 bg-white dark:bg-[#1f1b18] rounded-2xl tactile-card text-center border border-outline-variant/20 shadow-sm">
                    <h3 class="font-headline text-2xl text-primary mb-1">Top</h3>
                    <p class="text-xs font-semibold text-on-surface-variant">Sistem Peringkat</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════
         ABOUT SECTION
    ═══════════════════════════════════════ --}}
    <section class="py-12 md:py-20 overflow-hidden scroll-mt-20" id="tentang">
        <div class="max-w-[1140px] mx-auto px-5">
            <div class="flex flex-col md:flex-row items-center gap-10">
                {{-- Images --}}
                <div data-reveal="left" class="flex-1 w-full order-2 md:order-1">
                    <div class="grid grid-cols-2 gap-3 md:gap-4">
                        <img class="rounded-2xl h-44 md:h-64 w-full object-cover shadow-lg transform -rotate-2"
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfjJ1ss2boNbNlAzi2MXzKQQ-Zi3b5zsqjdD9juwnTpW7CwYJGCC9zO-1PMplgD5U_aAH2OziPCFI_wbRzgsFrUG1GbAadeemRphbJHKMPLjvpu8sLe2wAeJALoa1JthBG0J0ECsr2cNntfbjUcOoq-8H5H5uILSeNY3aH2tcMGhWD3rlA6KG2Kf4SLFba8lkO18nQcnXzwBiidwsURCKY07gqAeuuyPJAWaHxmYVCgpUoJKrkAiAT_-svtAgxvvYnU6dV7IP9YAA"/>
                        <img class="rounded-2xl h-44 md:h-64 w-full object-cover shadow-lg transform translate-y-4 rotate-2"
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuD_Ig2BxAQm9lpOE6GGHW02mreb0elST-SYfBstIZNBrHlg3Jh91eWLRUJdeqloWUg7VRJ6BrvVhhwRHge355q32rUoij4N3v3a6DPwymLdqGwyrdV0ul5fZZ4XAXPgazc1sS5El8Sikob9ctr0HVK7SKPoBGY26sKkS6VSGb_esi6RaOHl9GsCPBSW0nji8CuUJdrnPkH1xKzgogmI89bXzpvNIFwVPo2zmpFHdTxMpmRi0k90GrfHAtafLUVoCeWJRrTVZPQF7EM"/>
                    </div>
                </div>
                {{-- Text --}}
                <div data-reveal="right" data-reveal-delay="120" class="flex-1 order-1 md:order-2 text-center md:text-left">
                    <h2 class="font-headline text-3xl md:text-4xl text-primary mb-4 font-bold">Menghubungkan Tradisi<br class="hidden md:block"> dengan Masa Depan</h2>
                    <p class="text-base text-on-surface-variant mb-4">
                        Aksaraloka lahir dari kegelisahan akan mulai memudarnya kemampuan generasi muda dalam membaca dan menulis Aksara Jawa. Kami percaya bahwa bahasa bukan sekadar alat komunikasi, melainkan wadah nilai-nilai luhur bangsa.
                    </p>
                    <p class="text-base text-on-surface-variant mb-6 hidden sm:block">
                        Misi kami adalah mendemokratisasi akses pembelajaran Aksara Jawa melalui platform yang menyenangkan, mudah diakses, dan relevan dengan gaya hidup modern.
                    </p>
                    <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-2xl border-l-4 border-primary text-left">
                        <span class="material-symbols-outlined text-primary text-3xl shrink-0">volunteer_activism</span>
                        <div>
                            <p class="text-sm font-bold text-primary">Misi Pelestarian</p>
                            <p class="text-on-surface-variant text-xs font-medium mt-0.5">Setiap kuis yang kamu kerjakan membantu melestarikan identitas bangsa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════
         FEATURES SECTION
    ═══════════════════════════════════════ --}}
    <section class="py-12 md:py-20 bg-primary text-on-primary dark:bg-[#231b12] dark:text-[#f3ede4] scroll-mt-20" id="fitur">
        <div class="max-w-[1140px] mx-auto px-5">
            <div data-reveal="up" class="text-center mb-10 md:mb-14">
                <h2 class="font-headline text-3xl md:text-4xl mb-3 font-bold">Belajar Lebih Seru & Interaktif</h2>
                <p class="text-sm md:text-base text-on-primary/80 dark:text-[#bfb5a8] max-w-xl mx-auto">
                    Fitur-fitur unggulan yang dirancang khusus untuk memudahkan proses belajar Aksara Jawa.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div data-reveal="up" data-reveal-delay="0" class="bg-white/10 dark:bg-white/5 backdrop-blur p-6 md:p-8 rounded-3xl border border-white/20 dark:border-white/10 hover:bg-white/15 dark:hover:bg-white/10 transition-all group">
                    <div class="w-12 h-12 bg-secondary-container text-on-secondary-container rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[28px]">menu_book</span>
                    </div>
                    <h3 class="font-headline text-lg mb-2 font-bold">Materi & Kuis</h3>
                    <p class="text-sm text-on-primary/70 dark:text-[#bfb5a8] leading-relaxed">Belajar sistematis dari Aksara Nglegena hingga Pasangan dengan kuis interaktif di setiap tingkat.</p>
                </div>
                <div data-reveal="up" data-reveal-delay="90" class="bg-white/10 dark:bg-white/5 backdrop-blur p-6 md:p-8 rounded-3xl border border-white/20 dark:border-white/10 hover:bg-white/15 dark:hover:bg-white/10 transition-all group">
                    <div class="w-12 h-12 bg-tertiary-fixed text-on-tertiary-fixed-variant rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[28px]">school</span>
                    </div>
                    <h3 class="font-headline text-lg mb-2 font-bold">Platform Kelas</h3>
                    <p class="text-sm text-on-primary/70 dark:text-[#bfb5a8] leading-relaxed">Guru dapat membuat kelas digital, memberikan tugas, dan memantau perkembangan siswa.</p>
                </div>
                <div data-reveal="up" data-reveal-delay="180" class="bg-white/10 dark:bg-white/5 backdrop-blur p-6 md:p-8 rounded-3xl border border-white/20 dark:border-white/10 hover:bg-white/15 dark:hover:bg-white/10 transition-all group">
                    <div class="w-12 h-12 bg-on-secondary-container text-white dark:bg-[#5c4300] dark:text-[#ffdfa0] rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[28px]">forum</span>
                    </div>
                    <h3 class="font-headline text-lg mb-2 font-bold">Obrolan & Teman</h3>
                    <p class="text-sm text-on-primary/70 dark:text-[#bfb5a8] leading-relaxed">Cari teman baru, kirim permintaan, dan berdiskusi lewat chat real-time.</p>
                </div>
                <div data-reveal="up" data-reveal-delay="270" class="bg-white/10 dark:bg-white/5 backdrop-blur p-6 md:p-8 rounded-3xl border border-white/20 dark:border-white/10 hover:bg-white/15 dark:hover:bg-white/10 transition-all group">
                    <div class="w-12 h-12 bg-white text-primary dark:bg-[#ddb56d] dark:text-[#1b1306] rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[28px]">workspace_premium</span>
                    </div>
                    <h3 class="font-headline text-lg mb-2 font-bold">Gamifikasi Seru</h3>
                    <p class="text-sm text-on-primary/70 dark:text-[#bfb5a8] leading-relaxed">Kumpulkan XP, pertahankan streak harian, dan bersaing di papan peringkat global.</p>
                </div>
            </div>

            <div data-reveal="up" data-reveal-delay="150" class="text-center mt-10">
                <a href="{{ route('fitur') }}"
                   class="px-8 py-3.5 bg-white text-primary dark:bg-[#ddb56d] dark:text-[#1b1306] text-sm font-bold rounded-2xl inline-flex items-center gap-2 hover:bg-white/90 dark:hover:bg-[#e5c27f] hover:scale-105 active:scale-95 transition-all duration-200 shadow-md">
                    Jelajahi Semua Fitur
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════
         AKSARA SHOWCASE
    ═══════════════════════════════════════ --}}
    <section class="py-12 md:py-20">
        <div class="max-w-[1140px] mx-auto px-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                <div data-reveal="left" class="text-center md:text-left">
                    <h2 class="font-headline text-3xl md:text-4xl text-primary mb-4 font-bold">Mengenal Indahnya Hanacaraka</h2>
                    <p class="text-base text-on-surface-variant mb-8">
                        Setiap aksara memiliki cerita dan makna filosofis yang mendalam. Aksaraloka membantu Anda membedah setiap detailnya.
                    </p>
                    <div class="space-y-3 text-left">
                        @foreach(['Materi komprehensif: Nglegena, Sandhangan, Pasangan, dll.', 'Kuis untuk mengukur pemahaman di setiap tahap.', 'Kamus kosakata bahasa Jawa lengkap dengan tingkatannya.'] as $item)
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-[16px]">check</span>
                            </div>
                            <p class="text-sm md:text-base text-on-surface">{{ $item }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 md:gap-4">
                    @foreach([['ꦲ','Ha (Hana)','border-outline-variant/30'],['ꦤ','Na (Nata)','border-secondary border-2'],['ꦕ','Ca (Caraka)','border-outline-variant/30'],['ꦫ','Ra (Rasa)','border-outline-variant/30']] as $i => [$char,$label,$border])
                    <div data-reveal="scale" data-reveal-delay="{{ $i * 90 }}" class="bg-white dark:bg-[#1f1b18] p-6 md:p-10 rounded-3xl tactile-card flex flex-col items-center justify-center border {{ $border }} text-center shadow-sm hover:-translate-y-1 transition-transform duration-300">
                        <span class="text-5xl md:text-[64px] font-bold text-primary mb-2 leading-none aksara-font">{{ $char }}</span>
                        <p class="text-xs md:text-sm font-semibold text-on-surface-variant">{{ $label }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════
         CTA SECTION
    ═══════════════════════════════════════ --}}
    <section class="py-10 md:py-16 mb-10 px-5">
        <div class="max-w-[1140px] mx-auto">
            <div data-reveal="scale" class="relative bg-secondary-container rounded-[2rem] md:rounded-[3rem] p-8 md:p-14 overflow-hidden text-center">
                <div class="absolute top-0 right-0 p-4 opacity-10 pointer-events-none">
                    <span class="material-symbols-outlined text-[160px] md:text-[200px]" style="font-variation-settings: 'FILL' 1;">history_edu</span>
                </div>
                <div class="relative z-10">
                    <h2 class="font-headline text-3xl md:text-[2.6rem] tracking-tight text-on-secondary-container mb-3 font-bold leading-tight">Siap Menjadi Ahli Aksara?</h2>
                    <p class="text-[15px] md:text-base text-on-secondary-fixed-variant mb-8 max-w-md mx-auto leading-relaxed">
                        Gabung dengan ribuan pelajar dan buktikan cintamu pada budaya dengan menguasai Aksara Jawa.
                    </p>
                    <a href="{{ route('register') }}"
                       class="px-9 py-3.5 bg-primary text-on-primary text-[15px] font-semibold tracking-[0.01em] rounded-xl tactile-button inline-flex items-center hover:brightness-110 hover:-translate-y-0.5 active:scale-[0.98] transition-all duration-200 w-full sm:w-auto justify-center">
                        Mulai Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>
@endsection

@push('scripts')
<style>
    [data-reveal] {
        opacity: 0;
        transition:
            opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }
    [data-reveal="up"]    { transform: translateY(28px); }
    [data-reveal="left"]  { transform: translateX(-28px); }
    [data-reveal="right"] { transform: translateX(28px); }
    [data-reveal="scale"] { transform: scale(0.94) translateY(16px); }

    [data-reveal].is-visible {
        opacity: 1;
        transform: none;
    }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
<script>
    (function initScrollReveal() {
        const els = document.querySelectorAll('[data-reveal]');
        if (!els.length) return;

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || !('IntersectionObserver' in window)) {
            els.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = parseInt(el.dataset.revealDelay || '0', 10);
                el.style.transitionDelay = delay + 'ms';
                el.classList.add('is-visible');
                observer.unobserve(el);
            });
        }, {
            threshold: 0.14,
            rootMargin: '0px 0px -40px 0px',
        });

        els.forEach((el) => observer.observe(el));
    })();

    (function initHeroAksaraBg() {
        const section = document.getElementById('heroSection');
        const canvas = document.getElementById('heroAksaraBg');
        if (!section || !canvas) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const glyphs = ['ꦲ','ꦤ','ꦕ','ꦫ','ꦏ','ꦢ','ꦠ','ꦱ','ꦮ','ꦭ','ꦥ','ꦣ','ꦗ','ꦪ','ꦚ','ꦩ','ꦒ','ꦧ','ꦛ','ꦔ'];

        let width = 0;
        let height = 0;
        let dpr = 1;
        let cells = [];
        let rafId = null;

        const pointer = {
            x: -9999,
            y: -9999,
            tx: -9999,
            ty: -9999,
            nx: 0, // normalized -1..1 for gentle parallax
            ny: 0,
            tnx: 0,
            tny: 0,
            active: false,
            glow: 0,
        };

        function buildGrid() {
            const spacing = width < 640 ? 78 : 104;
            const cols = Math.ceil(width / spacing) + 2;
            const rows = Math.ceil(height / spacing) + 2;
            const offsetX = (width - (cols - 1) * spacing) / 2;
            const offsetY = (height - (rows - 1) * spacing) / 2;

            cells = [];
            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    cells.push({
                        x: offsetX + c * spacing,
                        y: offsetY + r * spacing,
                        glyph: glyphs[(r * 7 + c * 3) % glyphs.length],
                        heat: 0,
                    });
                }
            }
        }

        function resize() {
            const rect = section.getBoundingClientRect();
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = rect.width;
            height = rect.height;
            canvas.width = Math.max(1, Math.floor(width * dpr));
            canvas.height = Math.max(1, Math.floor(height * dpr));
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            buildGrid();
            render();
        }

        function render() {
            ctx.clearRect(0, 0, width, height);

            const isDark = document.documentElement.classList.contains('dark');

            if (!prefersReduced) {
                pointer.x += (pointer.tx - pointer.x) * 0.14;
                pointer.y += (pointer.ty - pointer.y) * 0.14;
                pointer.nx += (pointer.tnx - pointer.nx) * 0.08;
                pointer.ny += (pointer.tny - pointer.ny) * 0.08;
                pointer.glow += ((pointer.active ? 1 : 0) - pointer.glow) * 0.09;
            }

            // Soft golden spotlight around cursor
            if (pointer.glow > 0.01) {
                const spotRadius = width < 640 ? 170 : 260;
                const spot = ctx.createRadialGradient(pointer.x, pointer.y, 0, pointer.x, pointer.y, spotRadius);
                spot.addColorStop(0, `rgba(255, 198, 65, ${(isDark ? 0.15 : 0.11) * pointer.glow})`);
                spot.addColorStop(0.5, `rgba(221, 181, 109, ${(isDark ? 0.06 : 0.045) * pointer.glow})`);
                spot.addColorStop(1, 'rgba(255, 198, 65, 0)');
                ctx.fillStyle = spot;
                ctx.fillRect(0, 0, width, height);
            }

            const hoverRadius = width < 640 ? 140 : 220;
            const fontSize = width < 640 ? 22 : 26;
            const parallaxX = pointer.nx * -12;
            const parallaxY = pointer.ny * -10;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            let settling = false;

            for (const cell of cells) {
                const cx = cell.x + parallaxX;
                const cy = cell.y + parallaxY;

                // Soft vignette mask (fades gently toward outer edges & very top/bottom)
                const ex = Math.abs((cell.x / Math.max(1, width)) - 0.5) * 2;
                const ey = Math.abs((cell.y / Math.max(1, height)) - 0.5) * 2;
                const edgeDist = Math.hypot(ex * 0.85, ey * 0.95);
                const vignette = Math.max(0.12, Math.min(1, 1.18 - edgeDist * 0.78));

                const dx = cx - pointer.x;
                const dy = cy - pointer.y;
                const dist = Math.hypot(dx, dy);
                const targetHeat = (pointer.active && dist < hoverRadius)
                    ? Math.pow(1 - dist / hoverRadius, 1.7)
                    : 0;

                if (prefersReduced) {
                    cell.heat = targetHeat;
                } else {
                    cell.heat += (targetHeat - cell.heat) * 0.12;
                    if (Math.abs(cell.heat - targetHeat) > 0.004) settling = true;
                }

                // Subtle intersection dot
                const dotAlpha = ((isDark ? 0.075 : 0.045) + cell.heat * (isDark ? 0.22 : 0.14)) * vignette;
                ctx.fillStyle = isDark
                    ? `rgba(221, 181, 109, ${dotAlpha})`
                    : `rgba(107, 63, 0, ${dotAlpha})`;
                ctx.beginPath();
                ctx.arc(cx, cy + fontSize * 0.95, 1.1 + cell.heat * 0.6, 0, Math.PI * 2);
                ctx.fill();

                // Clean Aksara glyph (calm ambient base, warm gold reveal near cursor)
                const scale = 1 + cell.heat * 0.16;
                ctx.save();
                ctx.translate(cx, cy);
                ctx.scale(scale, scale);
                ctx.font = `500 ${fontSize}px "Noto Sans Javanese", serif`;

                if (isDark) {
                    const alpha = (0.055 + cell.heat * 0.62) * Math.max(vignette, cell.heat);
                    const r = Math.round(221 + cell.heat * 34);
                    const g = Math.round(181 + cell.heat * 28);
                    const b = Math.round(109 - cell.heat * 30);
                    ctx.fillStyle = `rgba(${r}, ${g}, ${b}, ${alpha})`;
                } else {
                    const alpha = (0.04 + cell.heat * 0.46) * Math.max(vignette, cell.heat);
                    const r = Math.round(107 + cell.heat * 48);
                    const g = Math.round(63 + cell.heat * 36);
                    const b = Math.round(0 + cell.heat * 8);
                    ctx.fillStyle = `rgba(${r}, ${g}, ${b}, ${alpha})`;
                }
                ctx.fillText(cell.glyph, 0, 0);
                ctx.restore();
            }

            const pSettling = Math.abs(pointer.tnx - pointer.nx) > 0.004 || Math.abs(pointer.tny - pointer.ny) > 0.004;
            if (pointer.active || pointer.glow > 0.01 || pSettling || settling) {
                rafId = requestAnimationFrame(render);
            } else {
                rafId = null;
            }
        }

        function startLoop() {
            if (rafId === null) {
                rafId = requestAnimationFrame(render);
            }
        }

        section.addEventListener('pointermove', (e) => {
            const rect = section.getBoundingClientRect();
            pointer.tx = e.clientX - rect.left;
            pointer.ty = e.clientY - rect.top;
            pointer.tnx = ((pointer.tx / Math.max(1, width)) - 0.5) * 2;
            pointer.tny = ((pointer.ty / Math.max(1, height)) - 0.5) * 2;
            if (!pointer.active) {
                pointer.x = pointer.tx;
                pointer.y = pointer.ty;
            }
            pointer.active = true;
            startLoop();
        });

        section.addEventListener('pointerleave', () => {
            pointer.active = false;
            pointer.tnx = 0;
            pointer.tny = 0;
            startLoop();
        });

        window.addEventListener('resize', resize);
        window.addEventListener('theme-changed', render);

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(resize);
        } else {
            resize();
        }
    })();

    // Scroll-linked Parallax (Option 3)
    (function initHeroScrollParallax() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced) return;

        const section = document.getElementById('heroSection');
        const bgCanvas = document.getElementById('heroAksaraBg');
        const textEl = document.querySelector('[data-parallax-text]');
        const mediaEl = document.querySelector('[data-parallax-media]');
        if (!section) return;

        let ticking = false;

        function update() {
            const rect = section.getBoundingClientRect();
            const h = Math.max(1, rect.height);
            // progress: 0 at top, 1 when scrolled past hero
            const progress = Math.min(1.2, Math.max(0, -rect.top / h));
            const clamped = Math.min(1, progress);

            if (bgCanvas) {
                bgCanvas.style.transform = `translate3d(0, ${(progress * 110).toFixed(2)}px, 0)`;
                bgCanvas.style.opacity = String(Math.max(0, 1 - clamped * 1.15).toFixed(3));
            }
            if (textEl) {
                textEl.style.transform = `translate3d(0, ${(progress * 36).toFixed(2)}px, 0)`;
                textEl.style.opacity = String(Math.max(0.15, 1 - clamped * 0.9).toFixed(3));
            }
            if (mediaEl) {
                const scale = (1 - clamped * 0.045).toFixed(4);
                mediaEl.style.transform = `translate3d(0, ${(progress * 64).toFixed(2)}px, 0) scale(${scale})`;
                mediaEl.style.opacity = String(Math.max(0.25, 1 - clamped * 0.7).toFixed(3));
            }

            ticking = false;
        }

        function onScroll() {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(update);
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        update();
    })();
</script>
@endpush

