<section id="hero" class="relative pt-32 pb-16 lg:pt-36 lg:pb-20 hero-pattern text-white overflow-hidden border-b border-[#0A2558]/30">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- 2-Column Academic Hero Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            
            <!-- Left Column: Title, Theme, and Actions (7 Cols) -->
            <div class="lg:col-span-7 space-y-6 text-left">
                
                <!-- Conference Subtitle Tag (Poster-Style Pill Badge) -->
                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-white/10 backdrop-blur-md shadow-lg border border-white/20">
                        <img src="{{ asset('images/logo-icset.png') }}?v={{ filemtime(public_path('images/logo-icset.png')) }}" alt="ICSET 2027 Logo" class="h-8 w-auto object-contain">
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md text-[#FEF3C7] text-xs font-black uppercase tracking-wider border border-white/20 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#F59E0B] animate-ping"></span>
                        <i data-lucide="award" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
                        <span>{{ __('The 1st International Conference') }}</span>
                    </div>
                </div>

                <!-- Main Heading with High-Contrast Typography Hierarchy -->
                <h1 class="text-3xl sm:text-5xl lg:text-5xl font-black tracking-tight leading-tight sm:leading-tight text-white">
                    <span>{{ __('International Conference on') }}</span> <br>
                    <span class="text-[#38BDF8] drop-shadow-sm">
                        {{ __('Sustainable Economic Transformation') }}
                    </span>
                </h1>

                <!-- Official Theme Plaque (Academic White Card with Gold Ribbon Stripe) -->
                <div class="bg-white text-[#0A2558] rounded-3xl p-6 sm:p-7 border-l-4 border-l-[#F59E0B] border border-slate-200 shadow-2xl space-y-2.5 kadu-card-hover">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black uppercase tracking-widest text-[#0D7A5F] flex items-center gap-1.5">
                            <i data-lucide="bookmark" class="w-3.5 h-3.5 text-[#0D7A5F]"></i>
                            <span>{{ __('Conference Main Theme') }}</span>
                        </span>
                        <span class="text-[10px] font-black px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] border border-[#F59E0B]/30">Official Symposium</span>
                    </div>
                    <p class="text-base sm:text-xl font-black text-[#0A2558] leading-snug">
                        “{{ $conference['theme'] }}”
                    </p>
                    <p class="text-xs text-slate-600 leading-relaxed font-medium">
                        {{ $conference['sub_theme'] ?? __('Digital Intelligence, Responsible Business and Inclusive Development') }}
                    </p>
                </div>

                <!-- Key Value Badges (Publication & Co-Hosts - Pill Format) -->
                <div class="flex flex-wrap items-center gap-2 pt-1 text-xs text-slate-200">
                    <span class="font-bold text-slate-300 text-[11px] uppercase mr-1">{{ __('Indexed By:') }}</span>
                    <span class="px-3 py-1 rounded-full bg-white text-[#0A2558] border border-slate-200 font-black flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-[#0D7A5F]"></i> Scopus
                    </span>
                    <span class="px-3 py-1 rounded-full bg-[#FEF3C7] text-[#0A2558] border border-[#FDE68A] font-black shadow-xs">Web of Science (CPCI)</span>
                    <span class="px-3 py-1 rounded-full bg-white text-[#0A2558] border border-slate-200 font-black shadow-xs">E3S / IOP Proceedings</span>
                </div>

                <!-- Integrated Action & Quick Lookup Pill Bar -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl sm:rounded-full p-2 border border-white/20 shadow-2xl flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-1.5 px-3 py-1">
                        <a href="#tracks" class="px-3 py-1.5 rounded-full text-xs font-bold text-white hover:bg-white/20 transition-all flex items-center gap-1">
                            <i data-lucide="layers" class="w-3.5 h-3.5 text-[#38BDF8]"></i>
                            <span>6 Tracks</span>
                        </a>
                        <a href="#cfp" class="px-3 py-1.5 rounded-full text-xs font-bold text-white hover:bg-white/20 transition-all flex items-center gap-1">
                            <i data-lucide="send" class="w-3.5 h-3.5 text-[#34D399]"></i>
                            <span>Call for Papers</span>
                        </a>
                        <a href="#fees" class="px-3 py-1.5 rounded-full text-xs font-bold text-white hover:bg-white/20 transition-all flex items-center gap-1">
                            <i data-lucide="tag" class="w-3.5 h-3.5 text-[#FBBF24]"></i>
                            <span>Fees</span>
                        </a>
                    </div>

                    <a href="{{ route('registration.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full font-black text-xs sm:text-sm text-slate-950 bg-[#F59E0B] hover:bg-[#D97706] shadow-lg shadow-[#F59E0B]/30 hover:scale-105 transition-all text-center flex-shrink-0">
                        <i data-lucide="user-plus" class="w-4 h-4 text-slate-950"></i>
                        <span>{{ __('Register Participant') }}</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-950"></i>
                    </a>
                </div>

            </div>

            <!-- Right Column: Official Conference Poster Frame with Rotating Stamp Badge -->
            <div class="lg:col-span-5 flex justify-center relative">
                
                <!-- Rotating Stamp Badge (Absolute Floating) -->
                <div class="absolute -top-7 -right-4 sm:-right-7 z-20 hidden sm:flex items-center justify-center w-28 h-28 pointer-events-none select-none">
                    <svg class="w-full h-full kadu-spin" viewBox="0 0 100 100">
                        <defs>
                            <path id="circlePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" />
                        </defs>
                        <text font-size="8.8" font-weight="900" fill="#FEF3C7" letter-spacing="1.5">
                            <textPath href="#circlePath" startOffset="0%">
                                • ICSET 2027 • FEB UNWAHAS • HYBRID •
                            </textPath>
                        </text>
                    </svg>
                    <!-- Center Icon inside Rotating Stamp -->
                    <div class="absolute w-12 h-12 rounded-full bg-[#0D7A5F] text-white flex items-center justify-center shadow-md border-2 border-white/20">
                        <i data-lucide="award" class="w-6 h-6 text-white"></i>
                    </div>
                </div>

                <div class="relative w-full max-w-sm sm:max-w-md">
                    
                    <!-- Outer Card Frame (Navy Elegance & Ice Slate Border) -->
                    <div class="relative bg-[#071D42] rounded-[2rem] p-3 sm:p-4 border-2 border-[#1E3A8A]/60 shadow-2xl overflow-hidden group kadu-card-hover">
                        
                        <!-- Poster Container -->
                        @if(!empty($conference['poster_image']))
                            <!-- Uploaded Custom Poster (Full View, No Cropping) -->
                            <div class="relative rounded-2xl overflow-hidden cursor-pointer bg-[#04122C] border border-[#0A2558]/50 shadow-inner group" onclick="openPosterModal('{{ asset('storage/' . $conference['poster_image']) }}')">
                                <img src="{{ asset('storage/' . $conference['poster_image']) }}" alt="ICSET 2027 Conference Poster" class="w-full h-auto block rounded-2xl group-hover:scale-[1.02] transition-transform duration-500">
                                
                                <div class="absolute inset-0 bg-[#04122C]/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="px-5 py-2.5 rounded-full bg-[#0D7A5F] text-white font-black text-xs flex items-center gap-1.5 shadow-xl">
                                        <i data-lucide="zoom-in" class="w-4 h-4 text-white"></i>
                                        <span>{{ __('Click to View Full Poster') }}</span>
                                    </span>
                                </div>
                            </div>
                        @else
                            <!-- Default Academic Conference Poster Card -->
                            <div class="relative aspect-[1/1.414] rounded-2xl overflow-hidden cursor-pointer bg-white p-5 sm:p-6 text-[#0A2558] flex flex-col justify-between border-2 border-slate-200 select-none shadow-lg" onclick="openPosterModal(null)">
                                
                                <!-- Poster Mockup Top -->
                                <div class="text-center space-y-1.5 border-b border-slate-200 pb-3">
                                    <div class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#0A2558] text-[10px] font-black tracking-wider uppercase border border-[#F59E0B]/30">
                                        <i data-lucide="award" class="w-3.5 h-3.5 text-[#0D7A5F]"></i>
                                        <span>UNWAHAS FEB • HYBRID CONFERENCE</span>
                                    </div>
                                    <h3 class="text-xl sm:text-2xl font-black tracking-tight leading-tight text-[#0A2558] uppercase mt-1">
                                        ICSET 2027
                                    </h3>
                                    <p class="text-[11px] text-[#0D7A5F] font-black uppercase tracking-widest">
                                        Call For Papers & Presentation
                                    </p>
                                </div>

                                <!-- Poster Mockup Center -->
                                <div class="text-center py-2 space-y-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-500 block">{{ __('Official Theme:') }}</span>
                                    <p class="text-xs sm:text-sm font-black text-[#0A2558] italic leading-snug px-1">
                                        “{{ $conference['theme'] }}”
                                    </p>
                                    
                                    <div class="flex items-center justify-center gap-1.5 pt-1 text-[10px]">
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#0D7A5F] text-white font-black shadow-xs">Scopus Indexed</span>
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#0A2558] font-black border border-[#F59E0B]/30">E3S / IOP Series</span>
                                    </div>
                                </div>

                                <!-- Poster Mockup Bottom Metadata -->
                                <div class="space-y-1.5 pt-3 border-t border-slate-200 text-[11px]">
                                    <div class="flex items-center justify-between text-slate-700">
                                        <span class="font-bold text-[#0D7A5F]">{{ __('Date:') }}</span>
                                        <span class="font-black text-[#0A2558]">{{ $conference['dates'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-700">
                                        <span class="font-bold text-[#0D7A5F]">{{ __('Venue:') }}</span>
                                        <span class="font-bold text-slate-800">Kampus 2 UNWAHAS Semarang</span>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-700">
                                        <span class="font-bold text-[#0D7A5F]">{{ __('Submission:') }}</span>
                                        <span class="font-bold text-slate-800">OJS UNWAHAS Portal</span>
                                    </div>
                                </div>

                                <!-- Hover Overlay -->
                                <div class="absolute inset-0 bg-[#0A2558]/80 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="px-5 py-2.5 rounded-full bg-[#0D7A5F] text-white font-black text-xs flex items-center gap-1.5 shadow-xl">
                                        <i data-lucide="zoom-in" class="w-4 h-4 text-white"></i>
                                        <span>{{ __('Click to View Full Poster') }}</span>
                                    </span>
                                </div>
                            </div>
                        @endif

                        <!-- Poster Action Bar Below (Pill Buttons) -->
                        <div class="grid grid-cols-2 gap-2 mt-3 pt-1">
                            <button type="button" onclick="openPosterModal({{ !empty($conference['poster_image']) ? "'" . asset('storage/' . $conference['poster_image']) . "'" : 'null' }})" class="py-2.5 px-4 rounded-full bg-white hover:bg-slate-100 text-[#0A2558] font-black text-xs flex items-center justify-center gap-1.5 transition-colors border border-slate-200 shadow-sm">
                                <i data-lucide="eye" class="w-3.5 h-3.5 text-[#0A2558]"></i>
                                <span>{{ __('Preview Poster') }}</span>
                            </button>

                            <a href="{{ !empty($conference['poster_image']) ? asset('storage/' . $conference['poster_image']) : route('conference.brochure') }}" target="_blank" download class="py-2.5 px-4 rounded-full bg-[#0D7A5F] hover:bg-[#0A634D] text-white font-black text-xs flex items-center justify-center gap-1.5 transition-colors shadow-sm">
                                <i data-lucide="download" class="w-3.5 h-3.5 text-white"></i>
                                <span>{{ __('Download Flyer') }}</span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- Metric Badges Row (Stats Counter Cards) -->
        <div class="mt-14 pt-10 border-t border-white/15 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6 text-center">
            <div class="p-5 rounded-[1.75rem] bg-[#071D42]/90 border border-[#1E3A8A]/40 shadow-md kadu-card-hover">
                <span class="block text-3xl sm:text-4xl font-black text-[#F59E0B]">6</span>
                <span class="text-xs sm:text-sm text-slate-100 mt-1 block font-bold">{{ __('Interdisciplinary Tracks') }}</span>
                <span class="text-[10px] text-slate-300">Economics to AI</span>
            </div>
            <div class="p-5 rounded-[1.75rem] bg-[#071D42]/90 border border-[#1E3A8A]/40 shadow-md kadu-card-hover">
                <span class="block text-3xl sm:text-4xl font-black text-white">4</span>
                <span class="text-xs sm:text-sm text-slate-100 mt-1 block font-bold">{{ __('Continents Represented') }}</span>
                <span class="text-[10px] text-slate-300">Asia, Australia, UAE, Japan</span>
            </div>
            <div class="p-5 rounded-[1.75rem] bg-[#071D42]/90 border border-[#1E3A8A]/40 shadow-md kadu-card-hover">
                <span class="block text-2xl sm:text-3xl font-black text-[#38BDF8] pt-1">Scopus</span>
                <span class="text-xs sm:text-sm text-slate-100 mt-1 block font-bold">{{ __('Proceedings Indexing') }}</span>
                <span class="text-[10px] text-slate-300">E3S & IOP Series</span>
            </div>
            <div class="p-5 rounded-[1.75rem] bg-[#071D42]/90 border border-[#1E3A8A]/40 shadow-md kadu-card-hover">
                <span class="block text-3xl sm:text-4xl font-black text-white">50+</span>
                <span class="text-xs sm:text-sm text-slate-100 mt-1 block font-bold">{{ __('Curated Topics') }}</span>
                <span class="text-[10px] text-slate-300">Peer-Reviewed Papers</span>
            </div>
            <div class="p-5 rounded-[1.75rem] bg-[#071D42]/90 border border-[#1E3A8A]/40 shadow-md col-span-2 sm:col-span-1 kadu-card-hover">
                <span class="block text-3xl sm:text-4xl font-black text-[#10B981]">2 Days</span>
                <span class="text-xs sm:text-sm text-slate-100 mt-1 block font-bold">{{ __('Hybrid Conference') }}</span>
                <span class="text-[10px] text-slate-300">Plenary & Breakout</span>
            </div>
        </div>

    </div>
</section>

<!-- Interactive Full Poster Lightbox Modal -->
<div id="posterModal" class="fixed inset-0 z-50 hidden bg-[#04122C]/85 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative bg-[#071D42] rounded-3xl border border-[#0A2558] max-w-2xl w-full max-h-[95vh] flex flex-col shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-4 border-b border-white/10 bg-[#04122C]">
            <div class="flex items-center gap-2">
                <i data-lucide="image" class="w-4 h-4 text-[#F59E0B]"></i>
                <span class="text-xs font-bold text-white uppercase tracking-wider">{{ __('Official Conference Poster') }}</span>
            </div>
            <button type="button" onclick="closePosterModal()" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Modal Body: Image or Interactive Card -->
        <div class="p-4 overflow-y-auto flex-1 flex items-center justify-center bg-[#04122C]/50">
            <img id="posterModalImg" src="" alt="Full Poster" class="hidden max-h-[80vh] w-auto max-w-full rounded-xl shadow-lg object-contain">
            
            <div id="posterModalMockup" class="w-full max-w-sm rounded-2xl bg-[#0A2558] p-6 text-white border border-[#1E3A8A]/50 space-y-4 shadow-xl">
                <div class="text-center space-y-1 pb-3 border-b border-white/15">
                    <span class="px-2 py-0.5 rounded bg-[#071D42] text-[#F59E0B] text-[10px] font-bold uppercase">FEB UNWAHAS</span>
                    <h3 class="text-xl font-black text-white">ICSET 2027</h3>
                    <p class="text-xs text-[#0D7A5F] font-bold uppercase">Call for Papers & Presentation</p>
                </div>
                <div class="space-y-2 text-center">
                    <p class="text-xs font-bold text-slate-200 italic">“{{ $conference['theme'] }}”</p>
                    <p class="text-[11px] text-slate-300">{{ $conference['dates'] }} • Kampus 2 UNWAHAS Semarang</p>
                </div>
                <div class="p-3 rounded-xl bg-[#071D42] border border-[#1E3A8A]/50 text-[11px] space-y-1.5">
                    <div class="flex justify-between"><span class="text-slate-300">Proceedings:</span><span class="font-bold text-[#F59E0B]">Scopus (E3S / IOP)</span></div>
                    <div class="flex justify-between"><span class="text-slate-300">CFP Launch:</span><span class="font-bold text-white">01 Dec 2026</span></div>
                    <div class="flex justify-between"><span class="text-slate-300">Submission:</span><span class="font-bold text-[#38BDF8]">icset.unwahas.ac.id</span></div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-4 border-t border-white/10 bg-[#04122C] flex items-center justify-between gap-3">
            <button type="button" onclick="closePosterModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/10 transition-colors">
                {{ __('Close') }}
            </button>
            <a id="posterModalDownloadBtn" href="{{ route('conference.brochure') }}" target="_blank" download class="px-5 py-2.5 rounded-xl bg-[#0D7A5F] hover:bg-[#0A634D] text-white font-black text-xs flex items-center gap-2 shadow-md">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>{{ __('Download Flyer (PDF/High-Res)') }}</span>
            </a>
        </div>

    </div>
</div>

<script>
function openPosterModal(imgUrl) {
    const modal = document.getElementById('posterModal');
    const modalImg = document.getElementById('posterModalImg');
    const modalMockup = document.getElementById('posterModalMockup');
    const downloadBtn = document.getElementById('posterModalDownloadBtn');

    if (imgUrl) {
        modalImg.src = imgUrl;
        modalImg.classList.remove('hidden');
        modalMockup.classList.add('hidden');
        downloadBtn.href = imgUrl;
    } else {
        modalImg.classList.add('hidden');
        modalMockup.classList.remove('hidden');
        downloadBtn.href = "{{ route('conference.brochure') }}";
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closePosterModal() {
    const modal = document.getElementById('posterModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePosterModal();
    }
});
</script>
