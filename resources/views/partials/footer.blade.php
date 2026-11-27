<footer class="bg-[#04122C] text-slate-300 py-16 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-12">
            
            <!-- Col 1: Brand & Identity -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="h-12 bg-white px-3 py-1.5 rounded-2xl flex items-center justify-center shadow-md">
                        <img src="{{ asset('images/logo-icset.png') }}" alt="Logo ICSET 2027" class="h-9 w-auto object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xl font-black text-white tracking-tight">ICSET</span>
                            <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-[#0D7A5F] text-white">2027</span>
                        </div>
                        <span class="text-[11px] font-bold text-slate-300/80 uppercase tracking-wider">{{ __('Faculty of Economics & Business UNWAHAS') }}</span>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-sm">
                    {{ __('The 1st International Conference on Sustainable Economic Transformation: Digital Intelligence, Responsible Business and Inclusive Development.') }}
                </p>

                <!-- Kadu Circular Social Media Buttons -->
                <div class="pt-2 flex items-center gap-2.5">
                    <a href="https://instagram.com/feb_unwahas" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white text-[#0A2558] hover:bg-[#0D7A5F] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="Instagram">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://youtube.com/@febunwahas" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white text-[#0A2558] hover:bg-[#0D7A5F] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="YouTube">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                    <a href="https://feb.unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white text-[#0A2558] hover:bg-[#0D7A5F] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="Website FEB">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                    </a>
                    <a href="mailto:{{ $conference['email'] }}" class="w-10 h-10 rounded-full bg-white text-[#0A2558] hover:bg-[#0D7A5F] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="Email Secretariat">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="pt-2 text-xs text-slate-300 space-y-1">
                    <p class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#38BDF8] flex-shrink-0"></i>
                        <span>Kampus 2 UNWAHAS, Semarang, Jawa Tengah, Indonesia</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-[#38BDF8] flex-shrink-0"></i>
                        <span>{{ $conference['email'] }}</span>
                    </p>
                </div>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('About the Conference') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#about" class="hover:text-[#38BDF8] transition-colors">{{ __('About') }}</a></li>
                    <li><a href="#tracks" class="hover:text-[#38BDF8] transition-colors">{{ __('Tracks') }}</a></li>
                    <li><a href="#speakers" class="hover:text-[#38BDF8] transition-colors">{{ __('Speakers') }}</a></li>
                    <li><a href="#timeline" class="hover:text-[#38BDF8] transition-colors">{{ __('Timeline') }}</a></li>
                    <li><a href="#fees" class="hover:text-[#38BDF8] transition-colors">{{ __('Fees') }}</a></li>
                </ul>
            </div>

            <!-- Col 3: Submission & Research -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Call for Papers') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#cfp" class="hover:text-[#38BDF8] transition-colors">{{ __('Author Guidelines & Requirements') }}</a></li>
                    <li><a href="https://ejournal.unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#38BDF8] transition-colors">OJS UNWAHAS Portal</a></li>
                    <li><a href="#publications" class="hover:text-[#38BDF8] transition-colors">{{ __('International Conference Proceedings') }}</a></li>
                    <li><a href="#publications" class="hover:text-[#38BDF8] transition-colors">{{ __('Supporting Journals') }}</a></li>
                    <li><a href="#cfp" class="hover:text-[#38BDF8] transition-colors">{{ __('Download E3S Template (.docx)') }}</a></li>
                </ul>
            </div>

            <!-- Col 4: Organization & Host -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Organizing & Scientific Committee') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#committee" class="hover:text-[#38BDF8] transition-colors">{{ __('Committee') }}</a></li>
                    <li><a href="#venue" class="hover:text-[#38BDF8] transition-colors">{{ __('Venue') }}</a></li>
                    <li><a href="https://unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#38BDF8] transition-colors">Universitas Wahid Hasyim</a></li>
                    <li><a href="https://feb.unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#38BDF8] transition-colors">FEB UNWAHAS</a></li>
                </ul>
            </div>

        </div>

        <!-- Bottom bar -->
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400 text-center md:text-left">
            <div>
                <p>© 2026 - 2027 ICSET Organizing Committee. All rights reserved.</p>
                <p class="text-[11px] text-slate-400 mt-1.5 flex items-center justify-center md:justify-start gap-1.5">
                    <span>{{ __('Developed & Powered by') }}</span>
                    <a href="https://uptpsid.unwahas.ac.id/" target="_blank" rel="noopener noreferrer" class="font-bold text-slate-300 hover:text-[#38BDF8] underline decoration-[#0D7A5F]/50 underline-offset-2 transition-colors">
                        UPT PSID UNWAHAS
                    </a>
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 text-slate-300">
                <span>Faculty of Economics and Business</span>
                <span class="text-white/20">•</span>
                <span>Universitas Wahid Hasyim</span>
                <span class="text-white/20">•</span>
                <a href="{{ route('admin.login') }}" class="text-slate-300 hover:text-[#38BDF8] font-semibold transition-colors">{{ __('Admin Portal') }}</a>
            </div>
        </div>
    </div>
</footer>
