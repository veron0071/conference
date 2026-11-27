<header id="main-nav" class="fixed top-3 sm:top-5 left-0 right-0 z-50 transition-all duration-300 px-3 sm:px-6 pointer-events-none">
    <div class="max-w-6xl mx-auto pointer-events-auto">
        <!-- Floating Pill Container (Navbar) -->
        <div id="nav-pill-container" class="bg-white/95 backdrop-blur-md rounded-full px-5 sm:px-6 py-2.5 sm:py-3 shadow-xl shadow-black/8 border border-slate-200 flex items-center justify-between gap-4 transition-all duration-300">
            
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center group py-0.5 flex-shrink-0">
                <img src="{{ asset('images/logo-icset.png') }}?v={{ filemtime(public_path('images/logo-icset.png')) }}" alt="ICSET 2027" class="h-10 sm:h-12 w-auto object-contain group-hover:scale-105 transition-transform duration-300">
            </a>

            <!-- Desktop Navigation Links (Pill Style) -->
            <nav class="hidden lg:flex items-center gap-1.5 xl:gap-2">
                <a href="{{ route('home') }}#about" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('About') }}</a>
                <a href="{{ route('home') }}#tracks" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('Tracks') }}</a>
                <a href="{{ route('home') }}#speakers" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('Speakers') }}</a>
                <a href="{{ route('home') }}#cfp" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('Call for Papers') }}</a>
                <a href="{{ route('home') }}#programme" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('Programme') }}</a>
                <a href="{{ route('home') }}#fees" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('Fees') }}</a>
                <a href="{{ route('home') }}#faq" class="text-xs xl:text-sm font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 px-3 xl:px-3.5 py-1.5 rounded-full transition-all">{{ __('FAQ') }}</a>
            </nav>

            <!-- Action CTA -->
            <div class="hidden sm:flex items-center gap-2.5 flex-shrink-0">
                <a href="{{ route('conference.brochure') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 border border-slate-200 transition-all">
                    <i data-lucide="download" class="w-3.5 h-3.5 text-[#0D7A5F]"></i>
                    <span>{{ __('Brochure') }}</span>
                </a>
                <a href="{{ route('registration.index') }}" class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs sm:text-sm font-black text-slate-950 bg-[#F59E0B] hover:bg-[#D97706] shadow-md shadow-[#F59E0B]/30 hover:scale-105 transition-all duration-200">
                    <i data-lucide="user-plus" class="w-4 h-4 text-slate-950"></i>
                    <span>{{ __('Register') }}</span>
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="flex items-center gap-2 lg:hidden">
                <button id="mobile-menu-btn" type="button" class="p-2 rounded-full text-slate-700 hover:text-[#0A2558] hover:bg-slate-100 focus:outline-none transition-colors border border-slate-200">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden mt-3 rounded-3xl bg-[#0A2558]/95 backdrop-blur-md border border-[#1E3A8A]/50 p-5 shadow-2xl space-y-1 text-white">
            <a href="{{ route('home') }}#about" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('About') }}</a>
            <a href="{{ route('home') }}#tracks" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('Tracks') }}</a>
            <a href="{{ route('home') }}#speakers" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('Speakers') }}</a>
            <a href="{{ route('home') }}#cfp" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('Call for Papers') }}</a>
            <a href="{{ route('home') }}#programme" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('Programme') }}</a>
            <a href="{{ route('home') }}#fees" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('Fees') }}</a>
            <a href="{{ route('home') }}#faq" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-white/90 hover:bg-white/10 hover:text-white transition-colors">{{ __('FAQ') }}</a>
            <a href="{{ route('conference.brochure') }}" target="_blank" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors">{{ __('Download Brochure') }}</a>
            <a href="{{ route('registration.check') }}" class="block px-3.5 py-2 rounded-xl text-sm font-bold text-white bg-[#071D42] border border-[#1E3A8A] mt-2">{{ __('Check Status') }}</a>
            
            <!-- Mobile Languages -->
            <div class="pt-3 mt-2 border-t border-white/15 flex flex-wrap gap-2 text-xs font-bold">
                <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1.5 rounded-full border {{ app()->getLocale() == 'en' ? 'bg-[#0D7A5F] text-white font-black' : 'bg-[#071D42] text-white border-white/20' }}">🇬🇧 EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="px-3 py-1.5 rounded-full border {{ app()->getLocale() == 'id' ? 'bg-[#0D7A5F] text-white font-black' : 'bg-[#071D42] text-white border-white/20' }}">🇮🇩 ID</a>
                <a href="{{ route('lang.switch', 'zh') }}" class="px-3 py-1.5 rounded-full border {{ app()->getLocale() == 'zh' ? 'bg-[#0D7A5F] text-white font-black' : 'bg-[#071D42] text-white border-white/20' }}">🇨🇳 中文</a>
                <a href="{{ route('lang.switch', 'ar') }}" class="px-3 py-1.5 rounded-full border {{ app()->getLocale() == 'ar' ? 'bg-[#0D7A5F] text-white font-black' : 'bg-[#071D42] text-white border-white/20' }}">🇸🇦 العربية</a>
                <a href="{{ route('lang.switch', 'ja') }}" class="px-3 py-1.5 rounded-full border {{ app()->getLocale() == 'ja' ? 'bg-[#0D7A5F] text-white font-black' : 'bg-[#071D42] text-white border-white/20' }}">🇯🇵 日本語</a>
            </div>

            <div class="pt-3 border-t border-white/15 flex flex-col gap-2">
                <a href="{{ route('registration.index') }}" class="text-center px-4 py-3 rounded-full text-sm font-black text-slate-950 bg-[#F59E0B] hover:bg-[#D97706] shadow-md">{{ __('Register Participant') }}</a>
            </div>
        </div>
    </div>
</header>
