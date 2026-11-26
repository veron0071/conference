<section id="speakers" class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-100 text-[#0A2558] text-xs font-black uppercase tracking-wider mb-4 border border-slate-200 shadow-xs">
                <i data-lucide="mic" class="w-4 h-4 text-[#0D7A5F]"></i>
                <span>{{ __('Distinguished Guests') }}</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-4xl font-black text-slate-900 tracking-tight">
                {{ __('Keynote & Invited Speakers') }}
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600">
                {{ __('Learn from internationally acclaimed researchers, chief editors, and policy leaders across four continents.') }}
            </p>
        </div>

        @php
            $keynote = $speakers->firstWhere('role', 'Keynote Speaker (Honorary)');
            $invitedSpeakers = $speakers->where('role', '!=', 'Keynote Speaker (Honorary)');
        @endphp

        <!-- Honorary Keynote Card (Large Prominent Plaque with Cropped Official Avatar) -->
        @if($keynote)
        <div class="mb-14 bg-[#0A2558] rounded-[2.25rem] p-8 sm:p-10 text-white shadow-2xl border-2 border-[#1E3A8A]/60 relative overflow-hidden kadu-card-hover">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#071D42] text-[#F59E0B] text-xs font-black uppercase tracking-wider border border-[#F59E0B]/40 shadow-xs">
                        <i data-lucide="award" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
                        <span>{{ __($keynote->role) }}</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-black text-white leading-tight">
                        {{ $keynote->name }}
                    </h3>
                    <p class="text-[#38BDF8] font-black text-base sm:text-lg">
                        {{ $keynote->institution }}
                    </p>
                    <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-2xl font-normal">
                        {{ __($keynote->bio ?? 'Delivering the national keynote address on integrating digital intelligence, research commercialization, and responsible business governance to accelerate sustainable economic transition.') }}
                    </p>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#071D42] border border-[#1E3A8A] text-slate-200 text-xs font-bold shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-[#10B981] animate-ping"></span>
                        <span>{{ __('Keynote speaker invitation in official coordination with university leadership') }}</span>
                    </div>
                </div>

                <div class="lg:col-span-4 flex justify-center lg:justify-end">
                    <div class="w-52 h-52 sm:w-60 sm:h-60 rounded-3xl bg-[#071D42] border-4 border-white/20 shadow-2xl overflow-hidden relative group">
                        @if($keynote->image)
                            <img src="{{ asset('storage/' . $keynote->image) }}" alt="{{ $keynote->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                <div class="w-20 h-20 rounded-full bg-[#0D7A5F] text-white flex items-center justify-center mb-3 shadow-md">
                                    <i data-lucide="landmark" class="w-10 h-10"></i>
                                </div>
                                <span class="text-sm font-extrabold text-white">{{ __('National Keynote') }}</span>
                                <span class="text-xs font-bold text-[#F59E0B] mt-1">{{ $keynote->title ?? 'BRIN / Indonesia' }}</span>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#071D42]/90 backdrop-blur-md border border-white/20 text-xs font-black text-white flex items-center gap-1.5 shadow-md">
                            <span>🇮🇩</span> <span>Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Invited Keynote Speakers Grid (4-Column Balanced Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 items-stretch">
            @foreach($invitedSpeakers as $spk)
            <div class="bg-slate-50 hover:bg-white rounded-[2rem] p-6 sm:p-7 border-2 border-slate-200 hover:border-[#0D7A5F]/40 shadow-xs hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group kadu-card-hover relative overflow-hidden">
                <div>
                    <!-- Card Top Pill: Role & Flag -->
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-[11px] font-black px-3.5 py-1 rounded-full bg-white text-[#0A2558] border border-slate-200 shadow-xs">
                            {{ __($spk->role) }}
                        </span>
                        <span class="text-2xl" title="{{ $spk->country }}">{{ $spk->flag ?? '🌐' }}</span>
                    </div>

                    <!-- Speaker Photo (Enlarged w-36 h-36, Crisp Border & Shadow) -->
                    <div class="w-36 h-36 mx-auto rounded-3xl bg-[#071D42] text-white flex items-center justify-center text-3xl font-black shadow-md mb-5 group-hover:scale-105 transition-transform duration-500 overflow-hidden border-4 border-white">
                        @if($spk->image)
                            <img src="{{ asset('storage/' . $spk->image) }}" alt="{{ $spk->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-white drop-shadow-xs">{{ strtoupper(substr($spk->name, 0, 2)) }}</span>
                        @endif
                    </div>

                    <!-- Name & Clean Affiliation (No Duplicate Titles) -->
                    <div class="text-center">
                        <h4 class="text-base font-black text-slate-900 group-hover:text-[#0A2558] transition-colors leading-snug min-h-[48px] flex items-center justify-center">
                            {{ $spk->name }}
                        </h4>

                        <div class="mt-2 space-y-0.5 text-center">
                            @if($spk->title && $spk->title !== $spk->institution && $spk->title !== $spk->university)
                                <p class="text-[11px] font-semibold text-slate-500 leading-snug italic">
                                    {{ $spk->title }}
                                </p>
                            @endif

                            @if($spk->institution)
                                <p class="text-xs font-extrabold text-[#0D7A5F] leading-snug">
                                    {{ $spk->institution }}
                                </p>
                            @endif

                            @if($spk->university && $spk->university !== $spk->institution)
                                <p class="text-xs font-black text-[#0A2558] leading-snug">
                                    {{ $spk->university }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Expertise Focus -->
                    @if($spk->topic)
                    <div class="mt-5 pt-3.5 border-t border-slate-200/80 text-xs text-slate-600 space-y-1">
                        <span class="font-extrabold text-slate-900 block text-[11px] uppercase tracking-wider">{{ __('Expertise Focus:') }}</span>
                        <p class="text-slate-600 font-medium text-[11px] leading-snug">{{ __($spk->topic) }}</p>
                    </div>
                    @endif
                </div>

                <!-- Card Bottom Status Pill -->
                <div class="mt-6 pt-3.5 border-t border-slate-200/80 flex items-center justify-center gap-1.5 text-xs font-black text-[#0D7A5F] bg-white py-2.5 rounded-full border border-slate-200 shadow-xs">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#0D7A5F]"></i>
                    <span>{{ ucfirst(__($spk->status)) }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-10 text-center text-xs sm:text-sm text-slate-500">
            <span class="font-bold text-slate-700">{{ __('Official Program:') }}</span> {{ __('Keynote presentations will take place at Auditorium CBT, Faculty of Medicine, Campus 2 Unwahas Semarang.') }}
        </div>

    </div>
</section>
