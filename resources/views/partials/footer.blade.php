<footer class="bg-[#38000d] text-slate-300 py-16 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-12">
            
            <!-- Col 1: Brand & Identity -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="h-11 bg-white px-3 py-1.5 rounded-full flex items-center justify-center shadow-md">
                        <img src="{{ asset('images/logo-feb-unwahas.png') }}" alt="Logo FEB UNWAHAS" class="h-8 w-auto object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xl font-black text-white tracking-tight">ICSET</span>
                            <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-[#D45060] text-white">2027</span>
                        </div>
                        <span class="text-[11px] font-bold text-[#F3E6D5]/80 uppercase tracking-wider">{{ __('Faculty of Economics & Business UNWAHAS') }}</span>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-sm">
                    {{ __('The 1st International Conference on Sustainable Economic Transformation: Digital Intelligence, Responsible Business and Inclusive Development.') }}
                </p>

                <!-- Kadu Circular Social Media Buttons -->
                <div class="pt-2 flex items-center gap-2.5">
                    <a href="https://instagram.com/feb_unwahas" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white text-[#800020] hover:bg-[#D45060] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="Instagram">
                        <i data-lucide="instagram" class="w-4 h-4"></i>
                    </a>
                    <a href="https://youtube.com/@febunwahas" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white text-[#800020] hover:bg-[#D45060] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="YouTube">
                        <i data-lucide="youtube" class="w-4 h-4"></i>
                    </a>
                    <a href="https://feb.unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white text-[#800020] hover:bg-[#D45060] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="Website FEB">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                    </a>
                    <a href="mailto:{{ $conference['email'] }}" class="w-10 h-10 rounded-full bg-white text-[#800020] hover:bg-[#D45060] hover:text-white flex items-center justify-center shadow-md hover:scale-110 transition-all duration-300" title="Email Secretariat">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="pt-2 text-xs text-slate-300 space-y-1">
                    <p class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#D45060] flex-shrink-0"></i>
                        <span>Kampus 2 UNWAHAS, Semarang, Jawa Tengah, Indonesia</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-[#D45060] flex-shrink-0"></i>
                        <span>{{ $conference['email'] }}</span>
                    </p>
                </div>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('About the Conference') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#about" class="hover:text-[#D45060] transition-colors">{{ __('About') }}</a></li>
                    <li><a href="#tracks" class="hover:text-[#D45060] transition-colors">{{ __('Tracks') }}</a></li>
                    <li><a href="#speakers" class="hover:text-[#D45060] transition-colors">{{ __('Speakers') }}</a></li>
                    <li><a href="#timeline" class="hover:text-[#D45060] transition-colors">{{ __('Timeline') }}</a></li>
                    <li><a href="#fees" class="hover:text-[#D45060] transition-colors">{{ __('Fees') }}</a></li>
                </ul>
            </div>

            <!-- Col 3: Submission & Research -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Call for Papers') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#cfp" class="hover:text-[#D45060] transition-colors">{{ __('Author Guidelines & Requirements') }}</a></li>
                    <li><a href="https://ejournal.unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#D45060] transition-colors">OJS UNWAHAS Portal</a></li>
                    <li><a href="#publications" class="hover:text-[#D45060] transition-colors">{{ __('International Conference Proceedings') }}</a></li>
                    <li><a href="#publications" class="hover:text-[#D45060] transition-colors">{{ __('Supporting Journals') }}</a></li>
                    <li><a href="#cfp" class="hover:text-[#D45060] transition-colors">{{ __('Download E3S Template (.docx)') }}</a></li>
                </ul>
            </div>

            <!-- Col 4: Organization & Host -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">{{ __('Organizing & Scientific Committee') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#committee" class="hover:text-[#D45060] transition-colors">{{ __('Committee') }}</a></li>
                    <li><a href="#venue" class="hover:text-[#D45060] transition-colors">{{ __('Venue') }}</a></li>
                    <li><a href="https://unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#D45060] transition-colors">Universitas Wahid Hasyim</a></li>
                    <li><a href="https://feb.unwahas.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#D45060] transition-colors">FEB UNWAHAS</a></li>
                </ul>
            </div>

        </div>

        <!-- Bottom bar -->
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400 text-center md:text-left">
            <div>
                <p>© 2026 - 2027 ICSET Organizing Committee. All rights reserved.</p>
                <p class="text-[11px] text-slate-400 mt-1.5 flex items-center justify-center md:justify-start gap-1.5">
                    <span>{{ __('Developed & Powered by') }}</span>
                    <a href="https://uptpsid.unwahas.ac.id/" target="_blank" rel="noopener noreferrer" class="font-bold text-[#F3E6D5] hover:text-[#D45060] underline decoration-[#D45060]/50 underline-offset-2 transition-colors">
                        UPT PSID UNWAHAS
                    </a>
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 text-slate-300">
                <span>Faculty of Economics and Business</span>
                <span class="text-white/20">•</span>
                <span>Universitas Wahid Hasyim</span>
                <span class="text-white/20">•</span>
                <a href="{{ route('admin.login') }}" class="text-slate-300 hover:text-[#D45060] font-semibold transition-colors">{{ __('Admin Portal') }}</a>
            </div>
        </div>
    </div>
</footer>
