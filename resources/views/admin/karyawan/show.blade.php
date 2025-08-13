@extends('layouts.admin')

@section('title', 'Detail Karyawan')

@section('content')
<div class="max-w-4xl mx-auto bg-white/95 p-8 rounded-2xl shadow-xl animate-fade-in-move border border-blue-50">
    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <h2 class="text-2xl font-extrabold text-blue-700 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 12a4 4 0 014 4H8a4 4 0 014-4z"/>
            </svg>
            Detail Karyawan
        </h2>
        <div class="flex items-center gap-2">
            <button onclick="openAbsensiModal()" class="inline-flex items-center gap-2 bg-blue-600 text-white font-bold px-4 py-2 rounded-lg shadow-lg hover:bg-blue-700 hover:scale-105 transition-all text-sm active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Riwayat & Rekap Absensi
            </button>
            <a href="{{ route('admin.karyawan.index') }}" class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 font-bold px-4 py-2 rounded-lg shadow-sm hover:bg-gray-200 transition-all text-sm active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- DETAIL KARYAWAN --}}
    <div class="grid md:grid-cols-2 gap-7 text-base text-blue-950 font-medium">
        <div>
            <p class="font-semibold text-blue-600 mb-1">Nama Lengkap</p>
            <div class="bg-blue-50/80 p-3 rounded-xl border border-blue-100 font-bold text-blue-800 shadow-sm">{{ $karyawan->nama_karyawan }}</div>
        </div>
        <div>
            <p class="font-semibold text-blue-600 mb-1">Email</p>
            <div class="bg-blue-50/80 p-3 rounded-xl border border-blue-100 select-all">{{ $karyawan->email }}</div>
        </div>
        <div>
            <p class="font-semibold text-blue-600 mb-1">Jabatan</p>
            <div class="bg-blue-50/80 p-3 rounded-xl border border-blue-100">{{ $karyawan->jabatan }}</div>
        </div>
        <div>
            <p class="font-semibold text-blue-600 mb-1">Nomor HP</p>
            <div class="bg-blue-50/80 p-3 rounded-xl border border-blue-100">{{ $karyawan->no_hp ?? '-' }}</div>
        </div>
        <div class="md:col-span-2">
            <p class="font-semibold text-blue-600 mb-1">Alamat</p>
            <div class="bg-blue-50/80 p-3 rounded-xl border border-blue-100">{{ $karyawan->alamat ?? '-' }}</div>
        </div>
        <div class="md:col-span-2">
            <p class="font-semibold text-blue-600 mb-2">Foto Wajah (untuk Absensi)</p>
            @if ($karyawan->fotos->isNotEmpty())
                <div class="flex flex-wrap gap-4 mt-2">
                    @foreach ($karyawan->fotos as $foto)
                        <img src="{{ asset('storage/' . $foto->path) }}" alt="Foto Karyawan"
                             class="w-24 h-24 object-cover rounded-xl border-2 border-blue-100 shadow-md cursor-pointer hover:ring-4 hover:ring-blue-300 hover:scale-110 transition-all duration-200"
                             onclick="openPhotoModal('{{ asset('storage/' . $foto->path) }}')">
                    @endforeach
                </div>
            @else
                <div class="italic text-gray-500 mt-2 bg-blue-50/80 p-3 rounded-xl border border-blue-100">Belum ada foto yang diunggah.</div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Foto -->
<div id="photoModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden">
    <div class="relative bg-white p-4 rounded-2xl shadow-2xl max-w-3xl w-full animate-fade-in-move">
        <button onclick="closePhotoModal()" class="absolute -top-4 -right-4 text-2xl text-white hover:text-red-500 hover:scale-125 transition-all duration-150 font-bold bg-blue-600 rounded-full w-10 h-10 flex items-center justify-center shadow-lg">
            &times;
        </button>
        <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[80vh] mx-auto rounded-lg shadow-xl border-4 border-white">
    </div>
</div>

<!-- [DIUBAH] Modal Riwayat Absensi & Download -->
<div id="absensiModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden p-4">
    <div class="relative bg-white rounded-2xl shadow-2xl max-w-5xl w-full animate-fade-in-move max-h-[90vh] flex flex-col">
        {{-- HEADER MODAL --}}
        <div class="flex-shrink-0 flex items-start justify-between p-5 border-b border-blue-100 bg-blue-50/70 rounded-t-2xl">
            <div>
                <h2 class="text-xl font-extrabold text-blue-800">Riwayat & Rekap Absensi</h2>
                <p class="text-sm text-blue-700">Detail untuk <span class="font-bold">{{ $karyawan->nama_karyawan }}</span></p>
            </div>
            <button onclick="closeAbsensiModal()" class="text-2xl text-blue-400 hover:text-blue-700 hover:scale-125 transition-all duration-150 font-bold bg-blue-100 rounded-full w-9 h-9 flex items-center justify-center shadow-sm">
                &times;
            </button>
        </div>

        {{-- KONTEN MODAL (BISA SCROLL) --}}
        <div class="flex-grow overflow-y-auto p-6 custom-scrollbar space-y-6">
            {{-- DOWNLOAD REKAP (WARNA BIRU) --}}
            <div class="bg-blue-50 border border-blue-200 p-6 rounded-2xl shadow-md">
                <h3 class="text-lg font-extrabold text-blue-800 mb-4 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 11l5 5 5-5M12 4v12" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Download Rekap
                </h3>
                <form action="{{ route('admin.pengaturan.export_absensi') }}" method="GET" target="_blank">
                    <input type="hidden" name="karyawan_id" value="{{ $karyawan->id }}">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                            <input type="date" name="tanggal_dari" id="tanggal_dari" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                            <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl font-bold shadow-lg hover:scale-105 transition text-sm active:scale-95">
                                Download
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- RIWAYAT ABSENSI --}}
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                <h3 class="text-lg font-extrabold text-blue-700 mb-5 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Log Absensi Terakhir
                </h3>
                <div class="overflow-x-auto rounded-2xl border border-blue-100 bg-white">
                    <table class="min-w-full text-base text-gray-800">
                        <thead class="bg-blue-50 text-blue-700 uppercase text-left font-semibold">
                            <tr>
                                <th class="px-5 py-4">Tanggal</th>
                                <th class="px-5 py-4">Jam Masuk</th>
                                <th class="px-5 py-4">Jam Pulang</th>
                                <th class="px-5 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($absensis as $absen)
                                <tr class="border-b border-blue-50 hover:bg-blue-50/70 transition-all">
                                    <td class="px-5 py-4 font-semibold text-blue-900">{{ \Carbon\Carbon::parse($absen->tanggal)->isoFormat('dddd, D MMMM Y') }}</td>
                                    <td class="px-5 py-4">{{ $absen->jam_masuk ?? '-' }}</td>
                                    <td class="px-5 py-4">{{ $absen->jam_pulang ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="px-3 py-1 font-semibold leading-tight rounded-full text-xs shadow-sm
                                            @if(strtolower($absen->status) == 'hadir') bg-green-100 text-green-800
                                            @elseif(strtolower($absen->status) == 'izin') bg-yellow-100 text-yellow-800
                                            @elseif(strtolower($absen->status) == 'alpha') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ $absen->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-10 text-gray-500 italic">
                                        Belum ada riwayat absensi untuk karyawan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">
                    {{ $absensis->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.animate-fade-in-move {
    animation: fadeInMove 0.33s cubic-bezier(.42,0,.58,1.0) both;
}
@keyframes fadeInMove {
    0% { opacity: 0; transform: translateY(-24px) scale(0.97);}
    100% { opacity: 1; transform: translateY(0) scale(1);}
}
/* Custom Scrollbar Styling */
.custom-scrollbar::-webkit-scrollbar {
    width: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #93c5fd;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #60a5fa;
}
</style>
@endpush

@push('scripts')
<script>
    // Modal untuk Foto
    function openPhotoModal(src) {
        document.getElementById('modalImage').src = src;
        const modal = document.getElementById('photoModal');
        modal.classList.remove('hidden');
        modal.classList.add('animate-fade-in-move');
        setTimeout(() => modal.classList.remove('animate-fade-in-move'), 400);
    }

    function closePhotoModal() {
        const modal = document.getElementById('photoModal');
        modal.classList.add('hidden');
        document.getElementById('modalImage').src = '';
    }

    // Modal untuk Absensi
    function openAbsensiModal() {
        const modal = document.getElementById('absensiModal');
        modal.classList.remove('hidden');
        modal.classList.add('animate-fade-in-move');
        setTimeout(() => modal.classList.remove('animate-fade-in-move'), 400);
    }

    function closeAbsensiModal() {
        const modal = document.getElementById('absensiModal');
        modal.classList.add('hidden');
    }

    // Event Listeners untuk menutup modal
    document.getElementById('photoModal').addEventListener('click', function(e) {
        if (e.target === this) closePhotoModal();
    });
     document.getElementById('absensiModal').addEventListener('click', function(e) {
        if (e.target === this) closeAbsensiModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === "Escape") {
            closePhotoModal();
            closeAbsensiModal();
        }
    });
</script>
@endpush
