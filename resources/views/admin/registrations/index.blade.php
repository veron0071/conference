@extends('admin.layout')

@section('title', 'Participant Registrations | ICSET 2027 Admin')
@section('header_title', 'Participant & Author Registrations')

@section('content')
<div x-data="{ showBroadcastModal: false, platform: 'Zoom Meeting' }" class="space-y-6">

    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                <span>Manajemen & Verifikasi Peserta</span>
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Total Terdaftar: <strong class="text-slate-800">{{ $registrations->total() }} peserta</strong> • 
                Halaman {{ $registrations->currentPage() }} dari {{ $registrations->lastPage() }}
            </p>
        </div>

        <button @click="showBroadcastModal = true" type="button"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0A2558] hover:bg-[#071D42] text-white text-xs font-bold shadow-md shadow-navy/20 transition-all hover:scale-105 flex-shrink-0">
            <i data-lucide="video" class="w-4 h-4 text-[#F59E0B]"></i>
            <span>Broadcast Link Conference</span>
        </button>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <form action="{{ route('admin.registrations') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by code, participant name, email, or institution..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>

            <div>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                    <option value="">-- All Statuses --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.registrations') }}" class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold text-[10px]">
                    <tr>
                        <th class="px-5 py-3.5">Reg Code / Date</th>
                        <th class="px-5 py-3.5">Participant Details</th>
                        <th class="px-5 py-3.5">Category & Track</th>
                        <th class="px-5 py-3.5">Attendance</th>
                        <th class="px-5 py-3.5">Payment Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($registrations as $reg)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="font-mono font-extrabold text-emerald-700 block">{{ $reg->reg_number }}</span>
                            <span class="text-[11px] text-slate-400">{{ $reg->created_at->format('d M Y, H:i') }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-bold text-slate-900 block">{{ $reg->full_name }}</span>
                            <span class="text-slate-500 block">{{ $reg->email }} • {{ $reg->phone }}</span>
                            <span class="text-[11px] text-slate-400">{{ $reg->institution }} ({{ $reg->country }})</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 block w-max mb-1">
                                {{ $reg->category }}
                            </span>
                            @if($reg->track)
                                <span class="text-[11px] text-emerald-700 font-semibold">{{ $reg->track->code }}</span>
                            @else
                                <span class="text-[11px] text-slate-400">No Track</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="text-xs uppercase font-semibold text-slate-700">{{ $reg->attendance_type }}</span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                @if($reg->payment_status == 'verified') bg-emerald-100 text-emerald-800
                                @elseif($reg->payment_status == 'rejected') bg-rose-100 text-rose-800
                                @else bg-amber-100 text-amber-800
                                @endif">
                                {{ $reg->payment_status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.registrations.show', $reg->id) }}" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs">
                                    Review & Verify
                                </a>
                                <form action="{{ route('admin.registrations.delete', $reg->id) }}" method="POST" onsubmit="return confirm('Delete this registration record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                            No registrations found matching the filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $registrations->links() }}
        </div>
    </div>

    <!-- Modal Broadcast Meeting Link -->
    <div x-show="showBroadcastModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">
        
        <div @click.away="showBroadcastModal = false" class="bg-white rounded-3xl max-w-2xl w-full border border-slate-200 shadow-2xl overflow-hidden my-8"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">

            <!-- Modal Header -->
            <div class="bg-[#0A2558] p-6 text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center border border-white/20">
                        <i data-lucide="video" class="w-5 h-5 text-[#F59E0B]"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base tracking-tight text-white">Broadcast Link Conference Meeting</h3>
                        <p class="text-xs text-slate-300">Kirim email tautan Zoom / Google Meet resmi ke seluruh peserta terdaftar</p>
                    </div>
                </div>

                <button @click="showBroadcastModal = false" type="button" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-slate-300 hover:text-white transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('admin.registrations.broadcast-meeting') }}" method="POST" class="p-6 space-y-4 text-xs" onsubmit="return confirm('Apakah Anda yakin ingin menyiarkan link conference ini ke seluruh peserta target?');">
                @csrf

                <!-- Target Audience -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 uppercase">Target Peserta Penerima Email</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50/50 cursor-pointer transition-colors">
                            <input type="radio" name="target_audience" value="verified" checked class="text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="font-bold text-slate-800 block text-xs">Peserta Lunas</span>
                                <span class="text-[10px] text-slate-400">Status Verified</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50/50 cursor-pointer transition-colors">
                            <input type="radio" name="target_audience" value="online" class="text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="font-bold text-slate-800 block text-xs">Moda Online</span>
                                <span class="text-[10px] text-slate-400">Virtual Attendees</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50/50 cursor-pointer transition-colors">
                            <input type="radio" name="target_audience" value="all" class="text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="font-bold text-slate-800 block text-xs">Semua Peserta</span>
                                <span class="text-[10px] text-slate-400">Pending & Verified</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Platform & Subject -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5 uppercase">Platform</label>
                        <select name="platform" x-model="platform" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                            <option value="Zoom Meeting">Zoom Meeting</option>
                            <option value="Google Meet">Google Meet</option>
                            <option value="Microsoft Teams">Microsoft Teams</option>
                            <option value="YouTube Live / Zoom">YouTube Live / Zoom</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700 mb-1.5 uppercase">Subjek / Topik Sesi</label>
                        <input type="text" name="subject" required value="Link Akses Virtual Conference ICSET 2027"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <!-- Meeting URL -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 uppercase">Tautan Ruang Meeting (URL Link)</label>
                    <input type="url" name="meeting_url" required placeholder="https://zoom.us/j/123456789 atau https://meet.google.com/abc-defg-hij"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                </div>

                <!-- Meeting ID & Passcode -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5 uppercase">Meeting ID (Opsional)</label>
                        <input type="text" name="meeting_id" placeholder="Contoh: 890 1234 5678"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5 uppercase">Passcode / PIN (Opsional)</label>
                        <input type="text" name="passcode" placeholder="Contoh: ICSET2027"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none font-mono">
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5 uppercase">Tanggal Pelaksanaan</label>
                        <input type="text" name="meeting_date" value="3 - 4 Agustus 2027"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5 uppercase">Waktu / Jadwal</label>
                        <input type="text" name="meeting_time" value="08:00 WIB (GMT+7) s/d Selesai"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                </div>

                <!-- Additional Notes -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5 uppercase">Catatan / Pesan Tambahan Panitia</label>
                    <textarea name="additional_notes" rows="2" placeholder="Tuliskan petunjuk khusus, link buku panduan (guidebook), atau arahan presentasi..."
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                </div>

                <!-- Footer Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button @click="showBroadcastModal = false" type="button" class="py-2.5 px-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 font-bold transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 py-2.5 px-5 rounded-xl bg-[#0D7A5F] hover:bg-[#0A634D] text-white font-bold shadow-md shadow-emerald-700/20 transition-all hover:scale-105">
                        <i data-lucide="send" class="w-4 h-4 text-white"></i>
                        <span>Kirim Broadcast Email Sekarang</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
