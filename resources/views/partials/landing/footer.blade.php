<footer class="bg-inverse-surface text-surface dark:bg-[#0e0c0a] dark:text-[#f3ede4] dark:border-t dark:border-[#332d27] py-12">
    <div class="max-w-[1140px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-4 mb-6">
                
                    <span class="font-headline text-2xl font-bold text-white dark:text-[#f3ede4]">Aksaraloka</span>
                </div>
                <p class="text-base text-surface-variant dark:text-[#bfb5a8] max-w-sm">
                    Platform edukasi yang berkomitmen melestarikan warisan budaya Javanese melalui teknologi modern yang mudah dan menyenangkan.
                </p>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-white dark:text-[#f3ede4] mb-6">Navigasi</h4>
                <ul class="space-y-4 text-sm text-surface-variant dark:text-[#bfb5a8]">
                    <li><a class="hover:text-primary-fixed dark:hover:text-[#ddb56d] transition-colors" href="{{ route('landing') }}">Beranda</a></li>
                    <li><a class="hover:text-primary-fixed dark:hover:text-[#ddb56d] transition-colors" href="{{ route('tentang-kami') }}">Tentang Kami</a></li>
                    <li><a class="hover:text-primary-fixed dark:hover:text-[#ddb56d] transition-colors" href="{{ route('fitur') }}">Fitur</a></li>
                    <li><a class="hover:text-primary-fixed dark:hover:text-[#ddb56d] transition-colors" href="{{ route('dokumentasi') }}">Dokumentasi</a></li>
                    <li><a class="hover:text-primary-fixed dark:hover:text-[#ddb56d] transition-colors" href="#">Hubungi Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-white dark:text-[#f3ede4] mb-6">Ikuti Kami</h4>
                <div class="flex gap-4">
                    <a class="w-10 h-10 rounded-full bg-surface-variant/10 dark:bg-white/10 text-white dark:text-[#f3ede4] flex items-center justify-center hover:bg-primary-fixed hover:text-primary dark:hover:bg-[#ddb56d] dark:hover:text-[#1b1306] transition-all"
                        href="https://instagram.com/aksaraloka.learn"
                        target="_blank"
                        rel="noopener noreferrer">
                        <i class="fa-brands fa-instagram text-lg"></i>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-surface-variant/10 dark:bg-white/10 text-white dark:text-[#f3ede4] flex items-center justify-center hover:bg-primary-fixed hover:text-primary dark:hover:bg-[#ddb56d] dark:hover:text-[#1b1306] transition-all" href="#">
                        <span class="material-symbols-outlined">public</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-surface-variant/10 dark:bg-white/10 text-white dark:text-[#f3ede4] flex items-center justify-center hover:bg-primary-fixed hover:text-primary dark:hover:bg-[#ddb56d] dark:hover:text-[#1b1306] transition-all" href="#">
                        <span class="material-symbols-outlined">alternate_email</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="pt-12 border-t border-surface-variant/10 dark:border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-surface-variant dark:text-[#bfb5a8]">© 2026 Aksaraloka. Nguri-uri Budaya Jawi.</p>
            <div class="flex gap-6 text-xs text-surface-variant dark:text-[#bfb5a8]">
                <a class="hover:text-white dark:hover:text-[#f3ede4]" href="{{ route('dokumentasi') }}">Dokumentasi</a>
                <a class="hover:text-white dark:hover:text-[#f3ede4]" href="{{ route('privasi') }}">Kebijakan Privasi</a>
                <a class="hover:text-white dark:hover:text-[#f3ede4]" href="#">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

