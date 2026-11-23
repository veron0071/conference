<section id="faq" class="py-20 lg:py-28 bg-white relative border-t border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header (Kadu Pill Style) -->
        <div class="text-center max-w-3xl mx-auto mb-14">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FFF9F2] text-[#800020] text-xs font-black uppercase tracking-wider mb-4 border border-[#F3E6D5] shadow-xs">
                <i data-lucide="help-circle" class="w-4 h-4 text-[#D45060]"></i>
                <span>{{ __('Frequently Asked Questions') }}</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-4xl font-black text-slate-900 tracking-tight">
                {{ __('Everything You Need to Know') }}
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600">
                {{ __('Clear answers regarding paper submission, peer-review timelines, hybrid presentation modes, and registration policies.') }}
            </p>
        </div>

        <!-- FAQ Items (Kadu Rounded Accordion) -->
        <div class="space-y-4" id="faq-accordion">
            @forelse($faqs as $faq)
            <div class="bg-[#FFF9F2] hover:bg-white rounded-[1.75rem] border border-[#F3E6D5] overflow-hidden transition-all duration-300 shadow-xs hover:shadow-md kadu-card-hover">
                <button type="button" class="w-full p-6 text-left flex items-center justify-between gap-4 font-black text-slate-900 hover:text-[#800020] transition-colors" onclick="toggleFaq({{ $faq->id }})">
                    <span class="text-base sm:text-lg leading-snug">{{ __($faq->question) }}</span>
                    <div class="w-10 h-10 rounded-full bg-white border border-[#F3E6D5] flex items-center justify-center flex-shrink-0 shadow-xs">
                        <i id="faq-icon-{{ $faq->id }}" data-lucide="chevron-down" class="w-5 h-5 text-[#800020] transition-transform duration-300"></i>
                    </div>
                </button>
                <div id="faq-ans-{{ $faq->id }}" class="px-6 pb-6 text-slate-600 text-sm leading-relaxed hidden border-t border-slate-100/80 pt-3">
                    {{ __($faq->answer) }}
                </div>
            </div>
            @empty
            <div class="p-8 text-center bg-slate-50 rounded-[1.75rem] border border-slate-200 text-slate-500">
                {{ __('No FAQs available at the moment.') }}
            </div>
            @endforelse
        </div>

        <!-- Help Desk Banner (Kadu Rounded Container) -->
        <div class="mt-12 p-6 sm:p-7 rounded-[2rem] bg-[#FFF9F2] border border-[#F3E6D5] text-center flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm kadu-card-hover">
            <div class="text-left">
                <h4 class="text-base font-black text-[#800020]">{{ __('Have other questions not listed here?') }}</h4>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">{{ __('Our secretariat team is ready to assist you via email or WhatsApp.') }}</p>
            </div>
            <a href="https://wa.me/6281225001927" target="_blank" class="px-6 py-3 rounded-full bg-[#800020] hover:bg-[#5C0017] text-white font-extrabold text-xs sm:text-sm inline-flex items-center gap-2 shadow-md hover:scale-105 transition-all flex-shrink-0">
                <i data-lucide="message-circle" class="w-4 h-4 text-[#D45060]"></i>
                <span>{{ __('Contact Secretariat') }}</span>
            </a>
        </div>

    </div>
</section>

<script>
function toggleFaq(id) {
    const ans = document.getElementById('faq-ans-' + id);
    const icon = document.getElementById('faq-icon-' + id);
    if (!ans) return;
    
    const isHidden = ans.classList.contains('hidden');
    
    // Close other FAQs
    document.querySelectorAll('[id^="faq-ans-"]').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('[id^="faq-icon-"]').forEach(el => el.classList.remove('rotate-180'));

    if (isHidden) {
        ans.classList.remove('hidden');
        if (icon) icon.classList.add('rotate-180');
    }
}
</script>
