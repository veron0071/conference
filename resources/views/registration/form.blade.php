@extends('layouts.app')

@section('title', __('Participant Registration') . ' | ICSET 2027')

@section('content')
<section class="pt-28 sm:pt-32 pb-24 bg-[#F8FAFC] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- 2-Column Split-Screen Canvas (Kadu Asymmetric Layout) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            
            <!-- LEFT COLUMN: Sticky Prestige, Trust Anchor & Live Calculator (5 Cols) -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">
                
                <!-- Card 1: Official Symposium Plaque (Burgundy Hero Pattern) -->
                <div class="bg-[#0A2558] hero-pattern text-white rounded-[2.25rem] p-7 sm:p-8 border-2 border-[#E2E8F0]/40 shadow-2xl relative overflow-hidden kadu-card-hover">
                    <!-- Subtle Rotating Circular Stamp in Top Corner -->
                    <div class="absolute -top-6 -right-6 w-24 h-24 hidden sm:flex items-center justify-center pointer-events-none select-none opacity-40">
                        <svg class="w-full h-full kadu-spin" viewBox="0 0 100 100">
                            <defs>
                                <path id="leftCirclePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" />
                            </defs>
                            <text font-size="9" font-weight="900" fill="#E2E8F0" letter-spacing="1.5">
                                <textPath href="#leftCirclePath" startOffset="0%">
                                    • ICSET 2027 • FEB UNWAHAS •
                                </textPath>
                            </text>
                        </svg>
                    </div>

                    <!-- Official Logo Capsule -->
                    <div class="mb-4 inline-flex items-center bg-white px-4 py-2 rounded-2xl shadow-md border border-white/40">
                        <img src="{{ asset('images/logo-icset.png') }}" alt="ICSET 2027 Logo" class="h-9 w-auto object-contain">
                    </div>

                    <!-- Badge Pill -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#071D42] text-[#0D7A5F] text-xs font-black uppercase tracking-wider border border-[#0D7A5F]/30 shadow-xs mb-4">
                        <i data-lucide="award" class="w-3.5 h-3.5 text-[#0D7A5F]"></i>
                        <span>{{ __('Official Registration Portal') }}</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-snug">
                        {{ __('Join the Global Forum for Sustainable Economic Transformation') }}
                    </h2>
                    
                    <p class="text-xs sm:text-sm text-[#E2E8F0]/90 leading-relaxed font-normal pt-2">
                        {{ __('Convened by Faculty of Economics and Business, Universitas Wahid Hasyim (UNWAHAS) Semarang in hybrid mode.') }}
                    </p>

                    <!-- Key Benefits Checklist -->
                    <div class="pt-5 border-t border-white/15 space-y-3">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#0D7A5F] block">{{ __('Registration Inclusions:') }}</span>
                        
                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-100 font-medium">
                            <div class="w-5 h-5 rounded-full bg-[#0D7A5F] text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                                <i data-lucide="check" class="w-3 h-3 text-white"></i>
                            </div>
                            <span>{{ __('Scopus & Web of Science (CPCI) indexed proceedings') }}</span>
                        </div>

                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-100 font-medium">
                            <div class="w-5 h-5 rounded-full bg-[#0D7A5F] text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                                <i data-lucide="check" class="w-3 h-3 text-white"></i>
                            </div>
                            <span>{{ __('Official certificate with verifiable QR verification') }}</span>
                        </div>

                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-100 font-medium">
                            <div class="w-5 h-5 rounded-full bg-[#0D7A5F] text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                                <i data-lucide="check" class="w-3 h-3 text-white"></i>
                            </div>
                            <span>{{ __('Hybrid flexibility: In-person Semarang or virtual live Zoom') }}</span>
                        </div>

                        <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-100 font-medium">
                            <div class="w-5 h-5 rounded-full bg-[#0D7A5F] text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                                <i data-lucide="check" class="w-3 h-3 text-white"></i>
                            </div>
                            <span>{{ __('Peer-review feedback from international reviewers') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Live Package & Fee Summary Widget -->
                <div class="bg-white rounded-[2rem] p-6 sm:p-7 border border-[#E2E8F0] shadow-lg space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-[#F8FAFC] text-[#0A2558] border border-[#E2E8F0] flex items-center justify-center">
                                <i data-lucide="receipt" class="w-4 h-4 text-[#0D7A5F]"></i>
                            </div>
                            <span class="text-xs font-black uppercase tracking-wider text-slate-900">{{ __('Selected Package') }}</span>
                        </div>
                        <span id="summary-tier-badge" class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-[#F8FAFC] text-[#0A2558] border border-[#E2E8F0]">
                            {{ $selectedCategory ?? 'Select Tier Below' }}
                        </span>
                    </div>

                    <!-- Pricing Display -->
                    <div class="bg-[#F8FAFC] rounded-2xl p-4 border border-[#E2E8F0] space-y-1">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs font-bold text-slate-500 uppercase">{{ __('Early Bird Rate') }}:</span>
                            <span id="summary-early-price" class="text-xl sm:text-2xl font-black text-[#0A2558] font-mono">
                                {{ $fees->firstWhere('category', $selectedCategory)->early_bird ?? 'Select Category' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-600 pt-1 border-t border-[#E2E8F0]/60">
                            <span>{{ __('Regular Fee') }}:</span>
                            <span id="summary-regular-price" class="font-bold text-[#0D7A5F]">
                                {{ $fees->firstWhere('category', $selectedCategory)->regular ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <!-- Features Preview of Selected Tier -->
                    <div class="space-y-1.5 text-xs text-slate-600" id="summary-features-container">
                        @php
                            $activeFee = $fees->firstWhere('category', $selectedCategory) ?? $fees->first();
                        @endphp
                        @if($activeFee && is_array($activeFee->features))
                            @foreach($activeFee->features as $feat)
                            <div class="flex items-center gap-2">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#0A2558] flex-shrink-0"></i>
                                <span class="truncate">{{ __($feat) }}</span>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Card 3: Secretariat Helpdesk Chip -->
                <div class="bg-[#071D42] text-white rounded-2xl p-4 border border-[#0D7A5F]/30 shadow-md flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#0D7A5F] flex items-center justify-center text-white flex-shrink-0 shadow-sm">
                            <i data-lucide="help-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-white">{{ __('Need Registration Help?') }}</h4>
                            <p class="text-[11px] text-[#E2E8F0]/80">{{ __('Secretariat is ready on WhatsApp') }}</p>
                        </div>
                    </div>
                    <a href="https://wa.me/6281225001927?text=Halo%20Panitia%20ICSET%202027,%20saya%20ingin%20bertanya%20seputar%20pendaftaran%20konferensi." target="_blank" class="px-4 py-2 rounded-full bg-white hover:bg-[#E2E8F0] text-[#0A2558] font-black text-xs inline-flex items-center gap-1 shadow-sm transition-all hover:scale-105 flex-shrink-0">
                        <span>Chat</span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

            </div>

            <!-- RIGHT COLUMN: Modern Interactive Registration Form (7 Cols) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-[2.25rem] p-6 sm:p-9 lg:p-10 border border-[#E2E8F0] shadow-xl space-y-8">
                    
                    <!-- Header -->
                    <div class="border-b border-slate-100 pb-5">
                        <div class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-[#0D7A5F] mb-1">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>{{ __('Participant Portal') }}</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                            {{ __('ICSET 2027 Registration Form') }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            {{ __('Complete your credentials below. Payment receipt may be uploaded now or finalized following review.') }}
                        </p>
                    </div>

                    @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <div class="font-bold mb-1 flex items-center gap-2 text-rose-700">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            <span>{{ __('Please correct the errors below:') }}</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-xs text-rose-600">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('registration.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf

                        <!-- SECTION 1: Personal Details with Integrated Inner Icons -->
                        <div class="space-y-4">
                            <h3 class="text-sm font-black text-[#0A2558] uppercase tracking-wider flex items-center gap-2 pb-2 border-b border-[#E2E8F0]">
                                <i data-lucide="user" class="w-4 h-4 text-[#0D7A5F]"></i>
                                <span>{{ __('1. Personal & Institutional Information') }}</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                                <!-- Full Name -->
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        {{ __('Full Name (with Academic Titles)') }} <span class="text-[#0D7A5F] font-black">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="user" class="w-4 h-4 text-[#0A2558]"></i>
                                        </div>
                                        <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                            placeholder="e.g. Prof. Dr. Budi Santoso, M.Si."
                                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                                    </div>
                                </div>

                                <!-- Academic Title / Role -->
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        {{ __('Academic Role') }}
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="briefcase" class="w-4 h-4 text-[#0A2558]"></i>
                                        </div>
                                        <input type="text" name="academic_title" value="{{ old('academic_title') }}"
                                            placeholder="e.g. Lecturer / Researcher"
                                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                                    </div>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        {{ __('Email Address') }} <span class="text-[#0D7A5F] font-black">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="mail" class="w-4 h-4 text-[#0A2558]"></i>
                                        </div>
                                        <input type="email" name="email" value="{{ old('email') }}" required
                                            placeholder="author@university.ac.id"
                                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                                    </div>
                                </div>

                                <!-- Phone / WhatsApp -->
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        {{ __('WhatsApp Number') }} <span class="text-[#0D7A5F] font-black">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="phone" class="w-4 h-4 text-[#0A2558]"></i>
                                        </div>
                                        <input type="text" name="phone" value="{{ old('phone') }}" required
                                            placeholder="+62 812-3456-7890"
                                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                                    </div>
                                </div>

                                <!-- Country -->
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        {{ __('Country') }} <span class="text-[#0D7A5F] font-black">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="globe" class="w-4 h-4 text-[#0A2558]"></i>
                                        </div>
                                        <input type="text" name="country" value="{{ old('country', 'Indonesia') }}" required
                                            placeholder="Indonesia, Malaysia, Japan..."
                                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                                    </div>
                                </div>

                                <!-- Affiliation -->
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        {{ __('Affiliation / Institution') }} <span class="text-[#0D7A5F] font-black">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <i data-lucide="landmark" class="w-4 h-4 text-[#0A2558]"></i>
                                        </div>
                                        <input type="text" name="institution" value="{{ old('institution') }}" required
                                            placeholder="e.g. Universitas Wahid Hasyim, Semarang"
                                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: Category & Visual Attendance Mode Selector -->
                        <div class="space-y-4 pt-2">
                            <h3 class="text-sm font-black text-[#0A2558] uppercase tracking-wider flex items-center gap-2 pb-2 border-b border-[#E2E8F0]">
                                <i data-lucide="tag" class="w-4 h-4 text-[#0D7A5F]"></i>
                                <span>{{ __('2. Participation Tier & Mode') }}</span>
                            </h3>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('Registration Tier / Category') }} <span class="text-[#0D7A5F] font-black">*</span>
                                </label>
                                <select name="category" id="category-select" required onchange="handleCategoryChange(this.value)"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all bg-white text-slate-900 shadow-xs font-bold">
                                    <option value="">-- {{ __('Select Registration Category') }} --</option>
                                    @foreach($fees as $f)
                                    <option value="{{ $f->category }}" 
                                        data-early="{{ $f->early_bird }}" 
                                        data-regular="{{ $f->regular }}"
                                        data-features="{{ json_encode($f->features) }}"
                                        {{ (old('category', $selectedCategory) == $f->category) ? 'selected' : '' }}>
                                        {{ __($f->category) }} (Early: {{ $f->early_bird }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- VISUAL ATTENDANCE CARDS (Replacing plain dropdown) -->
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    {{ __('Attendance Presentation Mode') }} <span class="text-[#0D7A5F] font-black">*</span>
                                </label>
                                
                                <input type="hidden" name="attendance_type" id="attendance_type_input" value="{{ old('attendance_type', 'onsite') }}">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Card 1: Onsite Presentation -->
                                    <div id="mode-card-onsite" onclick="selectAttendanceMode('onsite')"
                                        class="cursor-pointer rounded-2xl p-4 sm:p-5 border-2 transition-all duration-300 relative flex flex-col justify-between mode-card active-mode-card">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="w-10 h-10 rounded-xl bg-[#0A2558] text-white flex items-center justify-center shadow-xs">
                                                <i data-lucide="building-2" class="w-5 h-5 text-white"></i>
                                            </div>
                                            <span class="mode-check-badge w-6 h-6 rounded-full bg-[#0A2558] text-white flex items-center justify-center shadow-xs">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-black text-slate-900">{{ __('Onsite Presentation') }}</h4>
                                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                                {{ __('Gedung CBT Kampus 2 UNWAHAS Semarang. Includes networking lunch, coffee break, conference kit & physical certificate.') }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Card 2: Virtual Hybrid -->
                                    <div id="mode-card-online" onclick="selectAttendanceMode('online')"
                                        class="cursor-pointer rounded-2xl p-4 sm:p-5 border-2 transition-all duration-300 relative flex flex-col justify-between mode-card inactive-mode-card">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#0A2558] flex items-center justify-center shadow-xs">
                                                <i data-lucide="video" class="w-5 h-5"></i>
                                            </div>
                                            <span class="mode-check-badge w-6 h-6 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center shadow-xs hidden">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-black text-slate-900">{{ __('Online / Virtual') }}</h4>
                                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                                {{ __('Live interactive Zoom breakout rooms. Includes digital certificate with QR and publication credentials.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: Manuscript / Presentation Track -->
                        <div class="space-y-4 pt-2">
                            <h3 class="text-sm font-black text-[#0A2558] uppercase tracking-wider flex items-center gap-2 pb-2 border-b border-[#E2E8F0]">
                                <i data-lucide="file-text" class="w-4 h-4 text-[#0D7A5F]"></i>
                                <span>{{ __('3. Manuscript & Track Scope') }}</span>
                            </h3>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('Curated Conference Track') }}
                                </label>
                                <select name="track_id"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all bg-white text-slate-900 shadow-xs">
                                    <option value="">-- {{ __('Select Conference Track') }} --</option>
                                    @foreach($tracks as $tr)
                                    <option value="{{ $tr->id }}" {{ (old('track_id', $selectedTrack) == $tr->id) ? 'selected' : '' }}>
                                        {{ $tr->code }}: {{ __($tr->title) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('Paper Title (Preliminary / Final)') }}
                                </label>
                                <input type="text" name="paper_title" value="{{ old('paper_title') }}"
                                    placeholder="e.g. AI-Driven ESG Integration in Halal Financial Ecosystems"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('Abstract Summary (Optional at Registration)') }}
                                </label>
                                <textarea name="abstract" rows="3"
                                    placeholder="Paste 150-250 words abstract summary..."
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0A2558] focus:border-[#0A2558] outline-none text-sm transition-all text-slate-900 bg-white shadow-xs">{{ old('abstract') }}</textarea>
                            </div>
                        </div>

                        <!-- SECTION 4: Payment Transfer with 1-Click Copy -->
                        <div class="space-y-4 pt-2">
                            <h3 class="text-sm font-black text-[#0A2558] uppercase tracking-wider flex items-center gap-2 pb-2 border-b border-[#E2E8F0]">
                                <i data-lucide="credit-card" class="w-4 h-4 text-[#0D7A5F]"></i>
                                <span>{{ __('4. Payment Details') }}</span>
                            </h3>

                            @php
                                $accNo = $conference['bank_account_number'] ?? '719225001927';
                            @endphp

                            <!-- Bank Transfer Box with 1-Click Copy -->
                            <div class="p-5 rounded-2xl bg-[#F8FAFC] border-2 border-[#E2E8F0] space-y-3 shadow-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black uppercase tracking-wider text-[#0A2558] flex items-center gap-1.5">
                                        <i data-lucide="landmark" class="w-4 h-4 text-[#0D7A5F]"></i>
                                        <span>Official Banking Account</span>
                                    </span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-white text-slate-700 border border-[#E2E8F0]">BSI Virtual/Manual</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-500 block">{{ __('Bank Entity:') }}</span>
                                        <span class="font-black text-slate-900 text-sm">{{ $conference['bank_name'] ?? 'Bank Syariah Indonesia (BSI)' }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-500 block">{{ __('Account Holder:') }}</span>
                                        <span class="font-black text-slate-900 text-sm truncate block">{{ $conference['bank_account'] ?? 'Panitia ICSET FEB UNWAHAS' }}</span>
                                    </div>
                                </div>

                                <!-- Account Number & Copy Button -->
                                <div class="flex items-center justify-between bg-white px-4 py-2.5 rounded-xl border border-[#E2E8F0] mt-2">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider">Account Number:</span>
                                        <span id="bank-acc-display" class="font-mono text-base font-black text-[#0A2558] tracking-wider">{{ $accNo }}</span>
                                    </div>
                                    <button type="button" onclick="copyBankAccount('{{ $accNo }}')" id="copy-btn"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0A2558] hover:bg-[#071D42] text-white text-xs font-bold transition-all shadow-xs">
                                        <i data-lucide="copy" class="w-3.5 h-3.5 text-[#0D7A5F]"></i>
                                        <span id="copy-text">{{ __('Copy') }}</span>
                                    </button>
                                </div>

                                <p class="text-[11px] text-slate-500 pt-1">
                                    {{ __('*Payment receipt may also be uploaded following acceptance notification.') }}
                                </p>
                            </div>

                            <!-- Upload Input -->
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('Upload Payment Proof (JPG, PNG, PDF max 5MB)') }}
                                </label>
                                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-[#0A2558] file:text-white hover:file:bg-[#071D42] transition-all bg-white text-slate-900 shadow-xs">
                            </div>
                        </div>

                        <!-- Submit Section -->
                        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <p class="text-xs text-slate-500 max-w-xs sm:max-w-sm">
                                {{ __('By submitting, you agree to the ICSET 2027 peer-review and publication ethics.') }}
                            </p>
                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-9 py-4 rounded-full font-black text-white bg-[#0D7A5F] hover:bg-[#0A634D] shadow-xl shadow-[#0D7A5F]/30 hover:scale-105 transition-all text-sm flex-shrink-0">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                <span>{{ __('Submit Registration Now') }}</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>

    </div>
</section>

<style>
    .mode-card {
        border-color: #e2e8f0;
        background-color: #ffffff;
    }
    .active-mode-card {
        border-color: #0A2558 !important;
        background-color: #F8FAFC !important;
        box-shadow: 0 10px 25px -5px rgba(128, 0, 32, 0.12) !important;
    }
    .inactive-mode-card:hover {
        border-color: #0A2558;
    }
</style>

<script>
    // Attendance Mode Card Selection
    function selectAttendanceMode(mode) {
        document.getElementById('attendance_type_input').value = mode;

        const onsiteCard = document.getElementById('mode-card-onsite');
        const onlineCard = document.getElementById('mode-card-online');
        const onsiteCheck = onsiteCard.querySelector('.mode-check-badge');
        const onlineCheck = onlineCard.querySelector('.mode-check-badge');

        if (mode === 'onsite') {
            onsiteCard.classList.add('active-mode-card');
            onsiteCard.classList.remove('inactive-mode-card');
            onsiteCheck.classList.remove('hidden');

            onlineCard.classList.remove('active-mode-card');
            onlineCard.classList.add('inactive-mode-card');
            onlineCheck.classList.add('hidden');
        } else {
            onlineCard.classList.add('active-mode-card');
            onlineCard.classList.remove('inactive-mode-card');
            onlineCheck.classList.remove('hidden');

            onsiteCard.classList.remove('active-mode-card');
            onsiteCard.classList.add('inactive-mode-card');
            onsiteCheck.classList.add('hidden');
        }
    }

    // Dynamic Category / Tier Summary Update
    function handleCategoryChange(val) {
        const select = document.getElementById('category-select');
        const selectedOpt = select.options[select.selectedIndex];
        if (!selectedOpt || !selectedOpt.value) return;

        const early = selectedOpt.getAttribute('data-early');
        const regular = selectedOpt.getAttribute('data-regular');
        const rawFeatures = selectedOpt.getAttribute('data-features');

        document.getElementById('summary-tier-badge').textContent = val;
        document.getElementById('summary-early-price').textContent = early || '-';
        document.getElementById('summary-regular-price').textContent = regular || '-';

        if (rawFeatures) {
            try {
                const feats = JSON.parse(rawFeatures);
                const container = document.getElementById('summary-features-container');
                container.innerHTML = '';
                feats.forEach(f => {
                    const div = document.createElement('div');
                    div.className = 'flex items-center gap-2';
                    div.innerHTML = `<i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#0A2558] flex-shrink-0"></i><span class="truncate">${f}</span>`;
                    container.appendChild(div);
                });
                lucide.createIcons();
            } catch(e) {}
        }
    }

    // 1-Click Copy Bank Account
    function copyBankAccount(text) {
        navigator.clipboard.writeText(text).then(() => {
            const btn = document.getElementById('copy-btn');
            const textSpan = document.getElementById('copy-text');
            textSpan.textContent = 'Copied!';
            btn.classList.add('bg-emerald-700');
            btn.classList.remove('bg-[#0A2558]');
            setTimeout(() => {
                textSpan.textContent = 'Copy';
                btn.classList.remove('bg-emerald-700');
                btn.classList.add('bg-[#0A2558]');
            }, 2000);
        });
    }

    // Initial state trigger
    document.addEventListener('DOMContentLoaded', () => {
        const initialMode = document.getElementById('attendance_type_input').value || 'onsite';
        selectAttendanceMode(initialMode);
    });
</script>
@endsection