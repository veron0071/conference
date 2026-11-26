<section id="about" class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Column: Story & Mission -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Section Pill Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-100 text-[#0A2558] text-xs font-black uppercase tracking-wider border border-slate-200 shadow-xs">
                    <i data-lucide="compass" class="w-4 h-4 text-[#0D7A5F]"></i>
                    <span>{{ __('About the Conference') }}</span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-snug">
                    {{ __('Navigating Global Economic Shifts with') }} <span class="text-[#0A2558]">{{ __('Digital Intelligence') }}</span> {{ __('& Sustainable Responsibility') }}
                </h2>

                <p class="text-slate-600 leading-relaxed text-base sm:text-lg">
                    {{ __('The 1st International Conference on Sustainable Economic Transformation (ICSET 2027) is a premier global forum convened by the Faculty of Economics and Business, Universitas Wahid Hasyim (UNWAHAS) in Semarang, Indonesia.') }}
                </p>

                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    {{ __('As world economies face intersecting headwinds—accelerated artificial intelligence, climate exigencies, ESG mandates, and socioeconomic disparities—ICSET 2027 serves as an intellectual nexus. We bridge forward-looking scholars, innovative practitioners, and forward-thinking policymakers across six comprehensive tracks spanning sustainable finance, halal economy, business governance, and digital breakthroughs.') }}
                </p>

                <!-- Value Props List (Why Attend ICSET 2027? - Exactly from Official Poster) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200 kadu-card-hover shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#0A2558] flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs border border-slate-200">
                            <i data-lucide="network" class="w-4 h-4 text-[#0D7A5F]"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900">{{ __('International Academic Networking') }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ __('Connect with scholars and experts from international institutions.') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200 kadu-card-hover shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#0A2558] flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs border border-slate-200">
                            <i data-lucide="share-2" class="w-4 h-4 text-[#0D7A5F]"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900">{{ __('Research Dissemination') }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ __('Present research findings and exchange scholarly perspectives.') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200 kadu-card-hover shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#0A2558] flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs border border-slate-200">
                            <i data-lucide="layers" class="w-4 h-4 text-[#0D7A5F]"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900">{{ __('Interdisciplinary Collaboration') }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ __('Explore connections across economics, management, accounting, finance, and digital innovation.') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200 kadu-card-hover shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-white text-[#0A2558] flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs border border-slate-200">
                            <i data-lucide="sparkles" class="w-4 h-4 text-[#0D7A5F]"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900">{{ __('Sustainable Development Impact') }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ __('Contribute to responsible business and inclusive economic transformation.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Host Faculty & Institutional Patron Endorsement -->
            <div class="lg:col-span-5">
                <div class="relative bg-[#0A2558] rounded-[2rem] p-8 text-white shadow-2xl border-2 border-[#1E3A8A]/50 space-y-6 kadu-card-hover">
                    
                    <!-- Header -->
                    <div class="flex items-center justify-between pb-4 border-b border-white/15">
                        <div class="flex items-center gap-3">
                            <div class="h-12 bg-white px-3 py-1.5 rounded-2xl flex items-center justify-center shadow-md">
                                <img src="{{ asset('images/logo-icset.png') }}" alt="Logo ICSET 2027" class="h-9 w-auto object-contain">
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm sm:text-base text-white">ICSET 2027</h3>
                                <p class="text-[11px] text-[#38BDF8] font-bold uppercase tracking-wider">FEB UNWAHAS</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#071D42] text-[#F59E0B] text-xs font-black border border-[#F59E0B]/30 shadow-sm">
                            Semarang
                        </span>
                    </div>

                    <!-- Patron / Dean Endorsement Message -->
                    <div class="p-4 rounded-2xl bg-[#071D42] border border-[#1E3A8A]/50 space-y-2">
                        <span class="text-[11px] font-bold text-[#F59E0B] uppercase tracking-wider block">Dean's Welcoming Remark</span>
                        <blockquote class="text-xs sm:text-sm text-slate-200 italic leading-relaxed">
                            “{{ __('ICSET 2027 is convened to provide an intellectual bridge between cutting-edge digital intelligence, green finance, and responsible business governance to accelerate resilient economic growth.') }}”
                        </blockquote>
                        <div class="pt-2 text-right">
                            <span class="text-xs font-extrabold text-white block">Prof. Dr. H. Hasan</span>
                            <span class="text-[10px] text-slate-300 font-medium">Dekan Fakultas Ekonomi dan Bisnis UNWAHAS</span>
                        </div>
                    </div>

                    <!-- Faculty Highlights / Credentials -->
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-white/10 text-slate-200">
                            <span class="font-medium">{{ __('Academic Programs') }}</span>
                            <span class="font-bold text-white">S1 Manajemen, S1 Ekonomi Islam, S2 MM</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-white/10 text-slate-200">
                            <span class="font-medium">{{ __('Research Center') }}</span>
                            <span class="font-bold text-white">Lab Riset & Inkubasi Bisnis FEB</span>
                        </div>
                        <div class="flex items-center justify-between py-2 text-slate-200">
                            <span class="font-medium">{{ __('Conference Portal') }}</span>
                            <span class="font-bold text-[#38BDF8]">icset.unwahas.ac.id</span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-white/15">
                        <a href="#speakers" class="block w-full py-3.5 px-4 rounded-xl text-center text-xs font-black text-white bg-[#0D7A5F] hover:bg-[#0A634D] transition-all shadow-md">
                            {{ __('Meet Our Keynote Speakers') }}
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
