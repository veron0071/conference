<section id="timeline" class="py-20 lg:py-28 bg-[#F8FAFC] relative border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white text-[#0A2558] text-xs font-black uppercase tracking-wider mb-4 border border-slate-200 shadow-xs">
                <i data-lucide="calendar-clock" class="w-4 h-4 text-[#0D7A5F]"></i>
                <span>{{ __('Important Dates') }}</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                {{ __('Conference Schedule & Deadlines') }}
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600">
                {{ __('Mark your calendar for official manuscript submission deadlines and conference dates.') }}
            </p>
        </div>

        <!-- Stepped Timeline Grid -->
        <div class="relative max-w-5xl mx-auto">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($timeline as $item)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs hover:shadow-xl transition-all duration-300 relative flex flex-col justify-between kadu-card-hover">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-black px-3 py-1 rounded-full 
                                @if($item->badge == 'Opening' || $item->badge == 'Kickoff') bg-[#0D7A5F] text-white shadow-xs
                                @elseif($item->badge == 'Batch 1') bg-[#FEF3C7] text-[#B45309] border border-[#F59E0B]/30
                                @elseif($item->badge == 'Batch 2') bg-sky-50 text-sky-800 border border-sky-200
                                @elseif(str_contains(strtolower($item->badge), 'deadline')) bg-rose-50 text-rose-800 border border-rose-300
                                @elseif($item->badge == 'Conference Day' || $item->badge == 'Main Event') bg-[#0A2558] text-white
                                @else bg-slate-100 text-slate-700
                                @endif">
                                {{ __($item->badge) }}
                            </span>
                            <div class="w-8 h-8 rounded-xl bg-slate-100 text-[#0A2558] flex items-center justify-center">
                                <i data-lucide="calendar" class="w-4 h-4 text-[#0D7A5F]"></i>
                            </div>
                        </div>

                        <span class="text-xs font-black uppercase tracking-wider text-[#0A2558] block mb-1">
                            {{ __($item->date_string) }}
                        </span>

                        <h4 class="text-base font-black text-slate-900 mb-2">
                            {{ __($item->title) }}
                        </h4>

                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            {{ __($item->description) }}
                        </p>
                    </div>

                    <div class="mt-6 pt-3 border-t border-slate-100 text-right">
                        @if($item->badge == 'Opening' || $item->badge == 'Kickoff')
                            <span class="text-[11px] font-bold text-[#0D7A5F] flex items-center justify-end gap-1">
                                <span class="w-2 h-2 rounded-full bg-[#10B981] animate-ping"></span>
                                {{ __('Submission Portal Open') }}
                            </span>
                        @elseif($item->badge == 'Conference Day' || $item->badge == 'Main Event')
                            <span class="text-[11px] font-black text-[#0A2558]">
                                {{ __('Hybrid Mode (Offline & Online)') }}
                            </span>
                        @elseif(str_contains(strtolower($item->badge), 'deadline'))
                            <span class="text-[11px] font-black text-rose-600">
                                {{ __('Strict Hard Deadline') }}
                            </span>
                        @else
                            <span class="text-[11px] text-slate-400">
                                {{ __('Key Milestone') }}
                            </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

        </div>

    </div>
</section>
