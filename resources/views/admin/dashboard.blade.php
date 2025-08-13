@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Aksi Cepat --}}
<div class="mb-8 animate-fade-in-move">
    <h2 class="text-lg font-extrabold text-blue-700 mb-3 flex items-center gap-2">
        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        Aksi Cepat
    </h2>
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('admin.karyawan.create') }}"
           class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-400 text-white rounded-xl hover:scale-105 hover:shadow-lg transition-all text-base font-semibold shadow">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah Karyawan
        </a>
        <a href="{{ route('admin.pengajuan_izin.index') }}"
           class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white rounded-xl hover:scale-105 hover:shadow-lg transition-all text-base font-semibold shadow">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
            Lihat Semua Izin
        </a>
        <a href="{{ route('admin.riwayat.absensi.index') }}"
           class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-400 text-white rounded-xl hover:scale-105 hover:shadow-lg transition-all text-base font-semibold shadow">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 17v-1a4 4 0 014-4h0a4 4 0 014 4v1M5 21h14M9 7a4 4 0 116 0"/></svg>
            Riwayat Absensi
        </a>
    </div>
</div>

{{-- Grid untuk Rekap & Izin --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8 animate-fade-in-move">
    {{-- Rekap Status Hari Ini --}}
    <div class="bg-white/95 p-7 rounded-2xl shadow-lg hover:shadow-2xl transition-all flex flex-col">
        <h3 class="text-lg font-extrabold text-blue-700 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
            Rekap Status Hari Ini
        </h3>
        <ul class="space-y-3 text-base text-gray-700">
            <li class="flex justify-between items-center">
                <span>✅ Masuk</span><span class="font-bold">{{ $absensiHariIni ?? 0 }} orang</span>
            </li>
            <li class="flex justify-between items-center">
                <span>📝 Izin Cuti</span><span class="font-bold">{{ $izinCuti ?? 0 }} orang</span>
            </li>
            <li class="flex justify-between items-center">
                <span>📄 Izin Lainnya</span><span class="font-bold">{{ $izinLain ?? 0 }} orang</span>
            </li>
            <li class="flex justify-between items-center">
                <span>❌ Tanpa Keterangan</span><span class="font-bold">{{ $tidakHadir ?? 0 }} orang</span>
            </li>
        </ul>
    </div>

    {{-- Pengajuan Izin Terbaru --}}
    <div class="bg-white/95 p-7 rounded-2xl shadow-lg hover:shadow-2xl transition-all flex flex-col">
        <h3 class="text-lg font-extrabold text-blue-700 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect width="16" height="16" x="4" y="4" rx="4" stroke-width="2"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 10h6m-3-3v6"/>
            </svg>
            Pengajuan Izin (Menunggu Persetujuan)
        </h3>
        <div class="flex-grow overflow-y-auto -mr-2 pr-2">
            <ul class="divide-y divide-blue-50">
                @forelse ($pengajuanIzinTerbaru as $izin)
                    <li class="py-3 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-semibold text-blue-800">{{ $izin->karyawan->nama_karyawan ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $izin->tanggal }} • {{ $izin->jenis }} <br> <span class="italic text-gray-400">{{ Str::limit($izin->alasan, 30) }}</span></div>
                        </div>
                        <div class="flex items-center gap-1">
                             <a href="{{ route('admin.pengajuan_izin.show', $izin->id) }}" class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md hover:bg-blue-200 transition">
                                Detail
                            </a>
                        </div>
                    </li>
                @empty
                    <li class="py-4 text-base text-gray-400 text-center">Tidak ada pengajuan izin yang menunggu persetujuan.</li>
                @endforelse
            </ul>
        </div>
        @if($pengajuanIzinTerbaru->isNotEmpty())
        <div class="mt-4 pt-4 border-t border-blue-100 flex-shrink-0">
            <a href="{{ route('admin.pengajuan_izin.index') }}" class="block w-full text-center bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold py-2 rounded-lg transition-all text-sm">
                Lihat Semua Pengajuan Izin
            </a>
        </div>
        @endif
    </div>
</div>

{{-- Log Absensi Terbaru (Full Width) --}}
<div class="bg-white/95 p-7 rounded-2xl shadow-lg hover:shadow-2xl transition-all animate-fade-in-move">
    <h2 class="text-lg font-extrabold text-blue-700 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        Log Absensi Terbaru
    </h2>
    <div class="overflow-x-auto rounded-lg border border-blue-100">
        <table class="min-w-full divide-y divide-blue-100">
            <thead class="bg-blue-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-blue-600 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-blue-600 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-blue-600 uppercase tracking-wider">Masuk</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-blue-600 uppercase tracking-wider">Pulang</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-blue-600 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-blue-50">
                @forelse ($logAbsensi ?? [] as $log)
                <tr class="hover:bg-blue-50/70 transition-all">
                    <td class="px-6 py-4 whitespace-nowrap text-base text-gray-800 font-semibold">{{ $log->karyawan->nama_karyawan ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-base text-gray-600">{{ $log->tanggal ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-base text-gray-600">{{ $log->jam_masuk ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-base text-gray-600">{{ $log->jam_pulang ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-base">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold shadow-sm
                            @if(strtolower($log->status) == 'hadir') bg-green-100 text-green-800
                            @elseif(strtolower($log->status) == 'izin') bg-yellow-100 text-yellow-800
                            @elseif(strtolower($log->status) == 'alpha') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($log->status ?? '-') }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-base text-gray-400 italic">Belum ada data absensi terbaru hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
