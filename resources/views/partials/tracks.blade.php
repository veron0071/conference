<section id="tracks" class="py-20 lg:py-28 bg-[#FFF9F2] relative border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header (Kadu Pill Style) -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white text-[#800020] text-xs font-black uppercase tracking-wider mb-4 border border-[#F3E6D5] shadow-xs">
                <i data-lucide="layers" class="w-4 h-4 text-[#D45060]"></i>
                <span>{{ __('Conference Tracks & Scope') }}</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-4xl font-black text-slate-900 tracking-tight">
                {{ __('6 Interdisciplinary Tracks for Scholarly Contribution') }}
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600">
                {{ __('Authors are warmly invited to submit empirical, theoretical, and methodological papers aligning with our six curated tracks.') }}
            </p>
        </div>

        <!-- 6 Track Cards Grid (Kadu Card Geometry & Hover Dynamics) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($tracks as $track)
            <div class="bg-white rounded-[2rem] p-7 shadow-xs hover:shadow-2xl transition-all duration-300 border border-[#F3E6D5] flex flex-col justify-between group kadu-card-hover">
                <div>
                    <!-- Track Header -->
                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-mono font-black px-3.5 py-1 rounded-full bg-[#FFF9F2] text-[#800020] tracking-wider border border-[#F3E6D5]">
                            {{ $track->code }}
                        </span>
                        <div class="w-12 h-12 rounded-2xl bg-[#FFF9F2] text-[#800020] border border-[#F3E6D5] flex items-center justify-center group-hover:bg-[#800020] group-hover:text-white transition-colors duration-300 shadow-xs">
                            @if($track->icon == 'trending-up')
                                <i data-lucide="trending-up" class="w-5 h-5"></i>
                            @elseif($track->icon == 'briefcase')
                                <i data-lucide="briefcase" class="w-5 h-5"></i>
                            @elseif($track->icon == 'calculator')
                                <i data-lucide="calculator" class="w-5 h-5"></i>
                            @elseif($track->icon == 'landmark')
                                <i data-lucide="landmark" class="w-5 h-5"></i>
                            @elseif($track->icon == 'cpu')
                                <i data-lucide="cpu" class="w-5 h-5"></i>
                            @else
                                <i data-lucide="globe" class="w-5 h-5"></i>
                            @endif
                        </div>
                    </div>

                    <!-- Track Title -->
                    <h3 class="text-xl font-black text-slate-900 mb-4 leading-snug group-hover:text-[#800020] transition-colors">
                        {{ __($track->title) }}
                    </h3>

                    <!-- Subtopics List -->
                    <div class="border-t border-slate-100 pt-4 mt-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-3">{{ __('Topic Scope:') }}</span>
                        <ul class="space-y-2">
                            @foreach($track->topics as $topic)
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D45060] mt-1.5 flex-shrink-0"></span>
                                <span>{{ __($topic->name) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Footer button in card (Pill Button) -->
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <a href="{{ route('registration.index', ['track' => $track->id]) }}" class="inline-flex items-center justify-between w-full px-5 py-2.5 rounded-full bg-[#FFF9F2] hover:bg-[#800020] text-[#800020] hover:text-white font-extrabold text-xs border border-[#F3E6D5] hover:border-[#800020] transition-all duration-200">
                        <span>{{ __('Register for this Track') }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Track note banner (Kadu Rounded Container) -->
        <div class="mt-12 p-6 sm:p-7 rounded-[2rem] bg-white border border-[#F3E6D5] shadow-md flex flex-col sm:flex-row items-center justify-between gap-4 kadu-card-hover">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-[#800020] text-white flex items-center justify-center flex-shrink-0 shadow-md">
                    <i data-lucide="help-circle" class="w-6 h-6 text-[#D45060]"></i>
                </div>
                <div>
                    <h4 class="text-base font-black text-slate-900">{{ __('Unsure which track fits your manuscript?') }}</h4>
                    <p class="text-xs sm:text-sm text-slate-600">{{ __('Our scientific committee will review your abstract and assign it to the most relevant track.') }}</p>
                </div>
            </div>
            <a href="{{ route('registration.index') }}" class="px-6 py-3 rounded-full bg-[#800020] hover:bg-[#5C0017] text-white text-xs sm:text-sm font-extrabold whitespace-nowrap shadow-md hover:scale-105 transition-all">
                {{ __('Register as Author / Participant') }}
            </a>
        </div>

    </div>
</section>
